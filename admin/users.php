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

$result = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main">

<div class="page-header">

<h1>
<i class="fa-solid fa-users"></i>
Registered Users
</h1>

</div>

<div class="table-container">

<table>

<tr>

<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Registered On</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<i class="fa-solid fa-user"></i>

<?php echo $row['fullname']; ?>

</td>

<td>

<i class="fa-solid fa-envelope"></i>

<?php echo $row['email']; ?>

</td>

<td>

<i class="fa-solid fa-phone"></i>

<?php echo $row['mobile']; ?>

</td>

<td>
    <i class="fa-solid fa-calendar"></i>
    <?php echo $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>
</div>
</div>

<?php include "../includes/footer.php"; ?>