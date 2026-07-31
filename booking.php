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

if(!isset($_GET['id'])){
    header("Location:events.php");
    exit();
}

$event_id = $_GET['id'];

$sql = "SELECT * FROM events WHERE id='$event_id'";
$result = mysqli_query($conn,$sql);
$event = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>

<title>Book Event</title>

<link rel="stylesheet" href="css/booking.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

</head>

<body>

<div class="container">

<div class="booking-card">

<img src="images/<?php echo $event['image']; ?>">

<h2><?php echo $event['event_name']; ?></h2>

<p><strong>Date:</strong> <?php echo $event['event_date']; ?></p>

<p><strong>Time:</strong> <?php echo $event['event_time']; ?></p>

<p><strong>Location:</strong> <?php echo $event['location']; ?></p>

<p><strong>Price:</strong> ₹<span id="price"><?php echo $event['price']; ?></span></p>

<form action="booking_process.php" method="POST">

<input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">

<label>Number of Tickets</label>

<input
type="number"
name="tickets"
id="tickets"
value="1"
min="1"
required>

<h3>Total : ₹<span id="total"><?php echo $event['price']; ?></span></h3>

<button type="submit">

Confirm Booking

</button>

</form>

</div>

</div>

<script>

const price = <?php echo $event['price']; ?>;

const ticket = document.getElementById("tickets");

const total = document.getElementById("total");

ticket.addEventListener("input",function(){

total.innerHTML = price * ticket.value;

});

</script>

</body>
</html>