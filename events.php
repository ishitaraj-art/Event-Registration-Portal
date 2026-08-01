<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "user")
{
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events | Event Portal</title>

    <link rel="stylesheet" href="css/events.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<header>

<div class="logo">
    EventPortal
</div>

<nav>
    <a href="index.html">Home</a>
    <a href="my_bookings.php">My Bookings</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
</nav>

</header>

<section class="welcome">

<h1>Welcome, <?php echo $_SESSION['fullname']; ?> 👋</h1>

<p>Discover and book exciting events.</p>

</section>

<section class="events">

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<div class="card-content">

<h2><?php echo $row['event_name']; ?></h2>

<p>
<i class="fa-solid fa-calendar"></i>

<?php echo $row['event_date']; ?>

</p>

<p>
<i class="fa-solid fa-clock"></i>

<?php echo $row['event_time']; ?>

</p>

<p>

<i class="fa-solid fa-location-dot"></i>

<?php echo $row['location']; ?>

</p>

<h3>₹<?php echo $row['price']; ?></h3>

<a href="booking.php?id=<?php echo $row['id']; ?>" class="btn">

Book Now

</a>

</div>

</div>

<?php

}

?>

</section>

</body>
</html>