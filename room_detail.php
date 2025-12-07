<?php
include 'config.php';
session_start();

// Define room data (Descriptions, Images, and Base Price)
$roomData = [
    'Superior Room' => [
        'price' => 3000,
        'description' => 'The pinnacle of luxury, featuring a magnificent king-size canopy bed and opulent, spacious living areas. Perfect for an indulgent and unforgettable stay. Enjoy personalized service in this extraordinary suite.',
        'features' => ['King Bed', 'Free Wi-Fi', 'Minibar', 'Ocean View', '24/7 Room Service', 'Marble Bathroom', 'Private Balcony'],
        'images' => ['image/hotel1photo.webp', 'image/hotel1.jpg', 'image/hotel3.jpg', 'image/hotel2photo.jpg'],
    ],
    'Deluxe Room' => [
        'price' => 2000,
        'description' => 'A lavish and colorful suite offering comfort and style with distinct lounge and sleeping areas. Designed with rich fabrics and modern furnishings for a truly relaxing experience.',
        'features' => ['Queen Bed', 'Free Wi-Fi', 'Minibar', 'Private Balcony', '24/7 Room Service', 'Ensuite Bathroom', 'Air Conditioning'],
        'images' => ['image/hotel2photo.jpg', 'image/hotel2.jpg', 'image/hotel4.jpg', 'image/hotel3.jpg'],
    ],
    'Guest House' => [
        'price' => 1500,
        'description' => 'Cozy and traditional decor offering a serene retreat with charming, hand-crafted furnishings. Provides a feeling of home away from home with personalized care.',
        'features' => ['Double Bed', 'Free Wi-Fi', 'Breakfast Included', 'Air Conditioning', 'Ensuite Bathroom', 'Room Safe'],
        'images' => ['image/hotel3photo.avif', 'image/hotel2.jpg', 'image/hotel3.jpg', 'image/hotel4.jpg'],
    ],
    'Single Room' => [
        'price' => 1000,
        'description' => 'A bright, minimalist space, ideal for solo travelers seeking comfort and convenience. Efficiently designed to maximize comfort without sacrificing style.',
        'features' => ['Single Bed', 'Free Wi-Fi', 'Workspace', 'Ensuite Bathroom', 'Daily Housekeeping'],
        'images' => ['image/hotel4photo.jpg', 'image/hotel2.jpg', 'image/hotel3.jpg', 'image/hotel4.jpg'],
    ],
];

$roomType = $_GET['room_type'] ?? 'Superior Room'; // Default to Superior Room if no type is passed
$roomDetails = $roomData[$roomType] ?? $roomData['Superior Room']; // Get details, fallback if invalid

$basePrice = $roomDetails['price'];
$taxRate = 0.15; // 15% fixed service fee
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo $roomType ?> | Hotel Athelentic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <link rel="stylesheet" href="./css/room_detail.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">
                <img src="./image/bluebirdlogo.png" alt="Logo" height="30" class="d-inline-block align-text-top">
                Hotel Athelentic
            </a>
            <div class="ms-auto">
                <a href="home.php" class="btn btn-secondary me-2">Back to Rooms</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">

            <div class="col-lg-8">
                <h1 class="mb-3"><?php echo $roomType; ?></h1>
                
                <div id="roomCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner rounded shadow">
                        <?php foreach ($roomDetails['images'] as $index => $image): ?>
                            <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                <img src="./<?php echo $image; ?>" class="d-block w-100 room-image" alt="Room Image <?php echo $index + 1; ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>

                <div class="card p-4 shadow-sm mb-4">
                    <h3 class="card-title">Room Overview</h3>
                    <p class="card-text"><?php echo $roomDetails['description']; ?></p>
                </div>

                <div class="card p-4 shadow-sm mb-4">
                    <h3 class="card-title">Key Features and Amenities</h3>
                    <div class="row">
                        <?php foreach ($roomDetails['features'] as $feature): ?>
                            <div class="col-md-6 mb-2">
                                <i class="fa-solid fa-check-circle text-primary me-2"></i> <?php echo $feature; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                </div>

            <div class="col-lg-4">
                <div class="card sticky-top reservation-card shadow-lg p-4" id="reservationFormCard">
                    <h3 class="text-center mb-4">Book Your Stay</h3>
                    <form action="#" method="POST">
                        
                        <div class="mb-3">
                            <label for="checkInDate" class="form-label">Check-in Date</label>
                            <input type="date" class="form-control" id="checkInDate" required>
                        </div>
                        <div class="mb-3">
                            <label for="checkOutDate" class="form-label">Check-out Date</label>
                            <input type="date" class="form-control" id="checkOutDate" required>
                        </div>

                        <div class="row mb-4">
                            <div class="col">
                                <label for="adults" class="form-label">Adults</label>
                                <input type="number" class="form-control" id="adults" value="1" min="1" required>
                            </div>
                            <div class="col">
                                <label for="children" class="form-label">Children</label>
                                <input type="number" class="form-control" id="children" value="0" min="0">
                            </div>
                        </div>

                        <div class="mb-4 p-3 bg-light rounded" id="priceSummary">
                            <h5 class="text-primary">Price Details:</h5>
                            <p class="mb-1">Rate per Night: <span id="basePriceDisplay">₹<?php echo number_format($basePrice, 2); ?></span></p>
                            <p class="mb-1">Nights: <span id="numNights">0</span></p>
                            <p class="mb-1">Subtotal: ₹<span id="subTotal">0.00</span></p>
                            <p class="mb-1">Service Fee (15%): ₹<span id="serviceFee">0.00</span></p>
                            <h4 class="mt-2 pt-2 border-top">Total Price: ₹<span id="finalTotal">0.00</span></h4>
                        </div>

                        <button type="button" id="reserveButton" class="btn btn-success w-100 btn-lg" disabled>Continue to Reservation</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <form id="bookingForm" action="room_confirm.php" method="POST">
        <input type="hidden" name="roomType" value="<?php echo $roomType; ?>">
        <input type="hidden" name="basePrice" value="<?php echo $basePrice; ?>">
        <input type="hidden" name="taxRate" value="<?php echo $taxRate; ?>">
        <input type="hidden" name="cin" id="formCheckIn">
        <input type="hidden" name="cout" id="formCheckOut">
        <input type="hidden" name="adults" id="formAdults">
        <input type="hidden" name="children" id="formChildren">
        <input type="hidden" name="numNights" id="formNumNights">
        <input type="hidden" name="finalTotal" id="formFinalTotal">
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="./javascript/room_detail.js"></script>
</body>
</html>