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

$sql="SELECT
bookings.id,
users.fullname,
events.event_name,
bookings.tickets,
bookings.total_amount,
bookings.booking_date

FROM bookings

INNER JOIN users
ON bookings.user_id=users.id

INNER JOIN events
ON bookings.event_id=events.id

ORDER BY bookings.id DESC";

$result=mysqli_query($conn,$sql);

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main">

<div class="page-header">

<h1>
<i class="fa-solid fa-ticket"></i>
All Bookings
</h1>

</div>

<div class="table-container">

<table>

<tr>

<th>ID</th>
<th>
<i class="fa-solid fa-user"></i>
User
</th>
<th>
<i class="fa-solid fa-calendar-days"></i>
Event
</th>
<th>
<i class="fa-solid fa-ticket"></i>
Tickets
</th>
<th>
<i class="fa-solid fa-indian-rupee-sign"></i>
Total Amount
</th>
<th>
<i class="fa-solid fa-calendar"></i>
Booking Date
</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<i class="fa-solid fa-user"></i>

<?php echo $row['fullname']; ?>

</td>

<td>

<i class="fa-solid fa-calendar-check"></i>

<?php echo $row['event_name']; ?>

</td>

<td><?php echo $row['tickets']; ?></td>

<td>

<span class="price">

₹<?php echo $row['total_amount']; ?>

</span>

</td>

<td><?php echo $row['booking_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>
</div>

<?php include "../includes/footer.php"; ?>