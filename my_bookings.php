<?php
session_start();
include("includes/db.php");

if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role']!="user"
)
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT bookings.id,
               events.event_name,
               events.event_date,
               events.event_time,
               events.location,
               events.image,
               bookings.tickets,
               bookings.total_amount
        FROM bookings
        INNER JOIN events
        ON bookings.event_id = events.id
        WHERE bookings.user_id = '$user_id'
        ORDER BY bookings.booking_date DESC";

$result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Bookings</title>

<link rel="stylesheet" href="css/my_bookings.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>

<body>

<header>

<h2>My Bookings</h2>

<a href="events.php">← Back to Events</a>

</header>

<div class="container">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="booking-card">

<img src="images/<?php echo $row['image']; ?>">

<div class="details">

<h2><?php echo $row['event_name']; ?></h2>

<p><strong>Date:</strong> <?php echo $row['event_date']; ?></p>

<p><strong>Time:</strong> <?php echo $row['event_time']; ?></p>

<p><strong>Location:</strong> <?php echo $row['location']; ?></p>

<p><strong>Tickets:</strong> <?php echo $row['tickets']; ?></p>

<p><strong>Total:</strong> ₹<?php echo $row['total_amount']; ?></p>

</div>

</div>

<?php

}

}else{

echo "<h2>No Bookings Found</h2>";

}

?>

</div>

</body>

</html>