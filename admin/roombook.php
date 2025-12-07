<?php
session_start();
include '../config.php';

// Check if room confirm was passed as a GET variable and is valid for admin confirmation
if(isset($_GET['id']) && isset($_GET['confirm']) && $_GET['confirm'] == 'true'){
    // This logic handles staff confirmation of pending reservations
    // The details of this confirmation logic are handled in the original roomconfirm.php logic if needed.
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="./css/roombook.css">
    <title>Hotel Athelentic - Admin</title>
    <style>
        /* Highlight confirmed rows in green */
        .table-confirmed {
            background-color: #d4edda !important; /* Light green background */
        }
    </style>
</head>

<body>
    <div id="guestdetailpanel">
        <form action="" method="POST" class="guestdetailpanelform">
            </form>
        <?php
            // The existing PHP reservation insertion logic (guestdetailsubmit)
        ?>
    </div>

    <?php if (isset($_SESSION['reservation_success_admin'])): ?>
    <script>
        swal({
            title: "Reservation Confirmed! ✅",
            text: "Reservation details have been saved and are now displayed.",
            icon: "success",
            button: "Close",
        }).then(() => {
            // Clear session data and refresh the iframe to show new data
            window.location.href = './roombook.php';
        });
    </script>
    <?php unset($_SESSION['reservation_success_admin']); endif; ?>

    
    <div class="searchsection">
        <input type="text" name="search_bar" id="search_bar" placeholder="search..." onkeyup="searchFun()">
        <button class="adduser" id="adduser" onclick="adduseropen()"><i class="fa-solid fa-bookmark"></i> Add</button>
        <form action="./exportdata.php" method="post">
            <button class="exportexcel" id="exportexcel" name="exportexcel" type="submit"><i class="fa-solid fa-file-arrow-down"></i></button>
        </form>
    </div>

    <div class="roombooktable" class="table-responsive-xl">
        <?php
            // Aggressive database query to fetch all data
            $roombooktablesql = "SELECT * FROM roombook";
            $roombookresult = mysqli_query($conn, $roombooktablesql);
            $nums = mysqli_num_rows($roombookresult);
            if (!$roombookresult) {
                // Display database error if the query failed
                echo "<div class='alert alert-danger'>Error fetching data: " . mysqli_error($conn) . "</div>";
            }
        ?>
        <table class="table table-bordered" id="table-data">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Country</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Type of Room</th>
                    <th scope="col">Type of Bed</th>
                    <th scope="col">No of Room</th>
                    <th scope="col">Meal</th>
                    <th scope="col">Check-In</th>
                    <th scope="col">Check-Out</th>
                    <th scope="col">No of Day</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="action">Action</th>
                    </tr>
            </thead>

            <tbody>
            <?php
            if ($roombookresult && mysqli_num_rows($roombookresult) > 0) {
                while ($res = mysqli_fetch_array($roombookresult)) {
                    $is_confirmed = ($res['stat'] == "Confirm");
            ?>
                <tr class="<?php echo $is_confirmed ? 'table-success' : ''; ?>"> 
                    <td><?php echo htmlspecialchars($res['id']) ?></td>
                    <td><?php echo htmlspecialchars($res['Name']) ?></td>
                    <td><?php echo htmlspecialchars($res['Email']) ?></td>
                    <td><?php echo htmlspecialchars($res['Country']) ?></td>
                    <td><?php echo htmlspecialchars($res['Phone']) ?></td>
                    <td><?php echo htmlspecialchars($res['RoomType']) ?></td>
                    <td><?php echo htmlspecialchars($res['Bed']) ?></td>
                    <td><?php echo htmlspecialchars($res['NoofRoom']) ?></td>
                    <td><?php echo htmlspecialchars($res['Meal']) ?></td>
                    <td><?php echo htmlspecialchars($res['cin']) ?></td>
                    <td><?php echo htmlspecialchars($res['cout']) ?></td>
                    <td><?php echo htmlspecialchars($res['nodays']) ?></td>
                    <td><?php echo htmlspecialchars($res['stat']) ?></td>
                    <td class="action">
                        <?php
                            if($is_confirmed)
                            {
                                echo "<button class='btn btn-success' disabled>Confirmed</button>";
                            }
                            else
                            {
                                // Link modified to confirm reservation via GET parameter
                                echo "<a href='roomconfirm.php?id=". $res['id'] ."'><button class='btn btn-success'>Confirm</button></a>";
                            }
                        ?>
                        <a href="roombookedit.php?id=<?php echo htmlspecialchars($res['id']) ?>"><button class='btn btn-primary'>Edit</button></a>
                        <a href="roombookdelete.php?id=<?php echo htmlspecialchars($res['id']) ?>"><button class='btn btn-danger'>Delete</button></a>
                    </td>
                </tr>
            <?php
                }
            } else {
                 echo "<tr><td colspan='14' class='text-center'>No reservations found in the database.</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</body>
<script src="./javascript/roombook.js"></script>
</html>