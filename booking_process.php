<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $user_id = $_SESSION['user_id'];
    $event_id = $_POST['event_id'];
    $tickets = $_POST['tickets'];

    // Get event price
    $sql = "SELECT price FROM events WHERE id='$event_id'";
    $result = mysqli_query($conn, $sql);
    $event = mysqli_fetch_assoc($result);

    $price = $event['price'];
    $total_amount = $price * $tickets;

    // Save booking
    $insert = "INSERT INTO bookings(user_id,event_id,tickets,total_amount)
               VALUES('$user_id','$event_id','$tickets','$total_amount')";

    if(mysqli_query($conn,$insert)){
        header("Location: success.php");
        exit();
    }else{
        echo "Booking Failed!";
    }
}
?>