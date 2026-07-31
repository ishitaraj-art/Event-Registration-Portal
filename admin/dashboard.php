<?php
session_start();

if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role']!="admin"
)
{
    header("Location: ../login.php");
    exit();
}

include "../includes/db.php";

$event = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM events"));
$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM users"));
$booking = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings"));
$revenue = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_amount) AS total FROM bookings"));

$totalRevenue = $revenue['total'] ?? 0;

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="welcome-box">
    <h1>Welcome, Admin 👋</h1>
    <p>Manage events, users, and bookings from one place.</p>
</div>


<div class="main">

<h1>Dashboard</h1>

<div class="card">
    <div class="card-icon events">
        <i class="fa-solid fa-calendar-days"></i>
    </div>

    <h3>Total Events</h3>
    <h1><?php echo $event['total']; ?></h1>
</div>

<div class="card">
    <div class="card-icon users">
        <i class="fa-solid fa-users"></i>
    </div>

    <h3>Total Users</h3>
    <h1><?php echo $user['total']; ?></h1>
</div>

<div class="card">
    <div class="card-icon bookings">
        <i class="fa-solid fa-ticket"></i>
    </div>

    <h3>Total Bookings</h3>
    <h1><?php echo $booking['total']; ?></h1>
</div>

<div class="card">
    <div class="card-icon revenue">
        <i class="fa-solid fa-indian-rupee-sign"></i>
    </div>

    <h3>Total Revenue</h3>
    <h1>₹<?php echo $totalRevenue; ?></h1>
</div>

</div>

</div>


<?php
include "../includes/footer.php";
?>