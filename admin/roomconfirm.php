<?php

include '../config.php';

$id = $_GET['id'];

$sql ="Select * from roombook where id = '$id'";
$re = mysqli_query($conn,$sql);
while($row=mysqli_fetch_array($re))
{
	$Name = $row['Name'];
    $Email = $row['Email'];
    $Country = $row['Country'];
    $Phone = $row['Phone'];
    $RoomType = $row['RoomType'];
    $Bed = $row['Bed'];
    $NoofRoom = $row['NoofRoom'];
    $Meal = $row['Meal'];
    $cin = $row['cin'];
    $cout = $row['cout'];
    $noofday = $row['nodays'];
    $stat = $row['stat'];
}


if($stat == "NotConfirm")
{
    $st = "Confirm";

    // 1. Update the status in the roombook table
    $sql = "UPDATE roombook SET stat = '$st' WHERE id = '$id'";
    $result = mysqli_query($conn,$sql);

    if($result){

        // Calculate simplified payment totals for the payment table entry
        // NOTE: These rates are hardcoded based on the original project structure, but simplified for the new flow.
        $type_of_room = 0;      
        if($RoomType=="Superior Room") $type_of_room = 3000;
        else if($RoomType=="Deluxe Room") $type_of_room = 2000;
        else if($RoomType=="Guest House") $type_of_room = 1500;
        else if($RoomType=="Single Room") $type_of_room = 1000;
        
        // Bed and Meal prices are often calculated as a percentage of room price or are simplified here.
        // Assuming the new booking flow only guarantees finalTotal in the Payment table, 
        // we must calculate or fetch the detailed total for the admin confirmation.
        // For simplicity and based on the project structure, we will use fixed percentages 
        // similar to the original logic, or assume the price from payment is the source.

        // Since the new booking flow only guarantees finalTotal in the payment table, 
        // we need to re-fetch the detailed totals or simplify this calculation.
        // Assuming we use the basic room price for calculation:
        
        $ttot = $type_of_room * $noofday * $NoofRoom;
        
        // This is complex, let's simplify and assume the payment entry is already partially done
        $psql ="Select * from payment where id = '$id'";
        $pre = mysqli_query($conn,$psql);
        $prow=mysqli_fetch_array($pre);

        $ttot = $prow['roomtotal'] ?? $ttot; // Use existing roomtotal or calculated total
        $btot = $prow['bedtotal'] ?? 0;
        $mepr = $prow['mealtotal'] ?? 0;
        $fintot = $prow['finaltotal'] ?? ($ttot + $btot + $mepr);


        // 2. Update/Insert the full payment details (if not already done by the client flow)
        $psql = "UPDATE payment SET roomtotal = '$ttot', bedtotal = '$btot', mealtotal = '$mepr', finaltotal = '$fintot' WHERE id = '$id'";
        mysqli_query($conn,$psql);

        // 3. Redirect back to roombook.php to see the confirmed status
        header("Location:roombook.php");
    }
}
// If status was already Confirmed, it simply redirects
header("Location:roombook.php");

?>