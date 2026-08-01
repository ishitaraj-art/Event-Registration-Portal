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

$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn,$sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile</title>

<link rel="stylesheet" href="css/profile.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>

<body>


<div class="profile-card">

<img src="images/profile.png" class="profile-img">

<h2><?php echo $user['fullname']; ?></h2>

<p><?php echo $user['email']; ?></p>

<p><?php echo $user['mobile']; ?></p>

<div class="buttons">

<a href="logout.php">Logout</a>
<a href="events.php" class="back-btn">
    <i class="fa-solid fa-arrow-left"></i> Back to Events
</a>

</div>

</div>

</body>
</html>