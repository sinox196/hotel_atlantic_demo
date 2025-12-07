<?php
include 'config.php';
session_start();

$errors = [];
$bookingData = [];
$show_success_popup = false;

// --- Processing POST data from room_detail.php (Step 1 - Initial data load) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['roomType']) && !isset($_POST['final_confirm'])) {
    // Collect booking details from the hidden form in room_detail.php
    $bookingData = [
        'roomType' => $_POST['roomType'],
        'basePrice' => filter_var($_POST['basePrice'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
        'taxRate' => filter_var($_POST['taxRate'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
        'cin' => $_POST['cin'],
        'cout' => $_POST['cout'],
        'adults' => (int)$_POST['adults'],
        'children' => (int)$_POST['children'],
        'numNights' => (int)$_POST['numNights'],
        'finalTotal' => filter_var($_POST['finalTotal'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION),
    ];
    
    // Basic validation to prevent empty booking attempts
    if (empty($bookingData['roomType']) || empty($bookingData['cin']) || empty($bookingData['cout']) || $bookingData['numNights'] <= 0) {
        // If data is bad, redirect home
        header("Location: home.php"); 
        exit;
    }
} 
// --- Processing final user confirmation (Step 2 - Database Insertion) ---
else if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['final_confirm'])) {
    
    // Retrieve passed data
    $Name = trim($_POST['Name'] ?? '');
    $Email = trim($_POST['Email'] ?? '');
    $Phone = trim($_POST['Phone'] ?? '');
    
    // Using correct lowercase keys
    $RoomType = $_POST['roomType'] ?? 'Unknown Room'; 
    $cin = $_POST['cin'] ?? date('Y-m-d');
    $cout = $_POST['cout'] ?? date('Y-m-d');
    $numNights = (int)($_POST['numNights'] ?? 0);
    $finalTotal = filter_var($_POST['finalTotal'] ?? 0, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    
    // --- Validation ---
    if (empty($Name)) {
        $errors[] = "Full Name is mandatory.";
    }
    if (empty($Phone)) {
        $errors[] = "Phone Number is mandatory.";
    }

    if (empty($errors)) {
        // Prepare fixed/default values for the roombook table
        $Bed = "Not Specified";
        $Meal = "Room only";
        $NoofRoom = 1; 
        $Country = "Not Specified"; 
        $stat = "NotConfirm";

        $sql = "INSERT INTO roombook (Name, Email, Country, Phone, RoomType, Bed, Meal, NoofRoom, cin, cout, nodays, stat) 
                VALUES ('$Name', '$Email', '$Country', '$Phone', '$RoomType', '$Bed', '$Meal', '$NoofRoom', '$cin', '$cout', '$numNights', '$stat')";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            $last_id = mysqli_insert_id($conn);
            
            // Simplified insertion into payment
            $psql = "INSERT INTO payment (id, Name, Email, RoomType, Bed, NoofRoom, cin, cout, noofdays, finaltotal) 
                     VALUES ('$last_id', '$Name', '$Email', '$RoomType', '$Bed', '$NoofRoom', '$cin', '$cout', '$numNights', '$finalTotal')";
            
            mysqli_query($conn, $psql);

            // SET FLAG TO SHOW POPUP AFTER HTML IS RENDERED
            $show_success_popup = true;
            
        } else {
            $errors[] = "Database Error: Could not save reservation. " . mysqli_error($conn);
        }
    }
    // If there were errors on confirmation, re-populate the booking data for display
    $bookingData = [
        'roomType' => $RoomType,
        'cin' => $cin,
        'cout' => $cout,
        'numNights' => $numNights,
        'finalTotal' => $finalTotal,
    ];
} else {
    // If script is accessed directly without necessary POST data
    header("Location: home.php");
    exit;
}

// Get display values for the review section
$displayNights = $bookingData['numNights'] ?? '...';
$displayTotal = number_format($bookingData['finalTotal'] ?? 0, 2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Reservation | Hotel Athelentic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="./css/room_detail.css">
    <style>
        .container { max-width: 900px; }
        .review-card { border-left: 5px solid #007bff; }
    </style>
</head>
<body>

    <div class="container my-5">
        <h2 class="mb-4 text-center">Finalize Your Reservation</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): echo "<p class='mb-1'>$error</p>"; endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="card p-4 review-card shadow-sm">
                    <h4>Booking Summary</h4>
                    <p class="mb-1">Room Type: **<?php echo htmlspecialchars($bookingData['roomType'] ?? 'N/A'); ?>**</p>
                    <p class="mb-1">Check-in: **<?php echo htmlspecialchars($bookingData['cin'] ?? 'N/A'); ?>**</p>
                    <p class="mb-1">Check-out: **<?php echo htmlspecialchars($bookingData['cout'] ?? 'N/A'); ?>**</p>
                    <p class="mb-1">Nights: **<?php echo htmlspecialchars($displayNights); ?>**</p>
                    <h4 class="mt-2 text-success">Total Price: **₹<?php echo $displayTotal; ?>**</h4>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card p-4 shadow-lg">
                    <h4>Guest Information</h4>
                    <form action="room_confirm.php" method="POST">
                        <div class="mb-3">
                            <label for="Name" class="form-label">Full Name <span class="text-danger">* (Mandatory)</span></label>
                            <input type="text" class="form-control" name="Name" value="<?php echo htmlspecialchars($Name ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="Phone" class="form-label">Phone Number <span class="text-danger">* (Mandatory)</span></label>
                            <input type="text" class="form-control" name="Phone" value="<?php echo htmlspecialchars($Phone ?? ''); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="Email" class="form-label">Email (Optional)</label>
                            <input type="email" class="form-control" name="Email" value="<?php echo htmlspecialchars($Email ?? ''); ?>">
                        </div>

                        <?php foreach ($bookingData as $key => $value): ?>
                            <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
                        <?php endforeach; ?>

                        <button type="submit" name="final_confirm" class="btn btn-success w-100 btn-lg mt-3">Confirm Reservation</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <?php if ($show_success_popup): ?>
    <script>
        // Use a slight delay to ensure the DOM is fully ready and SweetAlert is initialized
        setTimeout(function() {
            swal({
                title: 'Reservation Confirmed! ✅',
                text: 'Your reservation is complete. Redirecting to the home page...',
                icon: 'success',
                button: false, // Hide the button to force auto-redirect
                timer: 2000,
            }).then(() => {
                window.location.href = 'home.php';
            });
        }, 100); 
    </script>
    <?php endif; ?>
</body>
</html>