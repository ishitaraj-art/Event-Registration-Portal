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

$result = mysqli_query($conn,"SELECT * FROM events ORDER BY event_date ASC");

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main">

<div class="page-header">
    <h1>
<i class="fa-solid fa-calendar-days"></i>
Manage Events
</h1>

    <a href="add_event.php" class="add-btn">

<i class="fa-solid fa-plus"></i>
Add New Event

</a>
</div>

<div class="table-container">

<table>

<tr>

<th>ID</th>
<th>Image</th>
<th>Event Name</th>
<th>Category</th>
<th>Date</th>
<th>Time</th>
<th>Location</th>
<th>Price</th>
<th>Action</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>


<td>
<img class="event-img"
src="../images/<?php echo $row['image']; ?>">
</td>

<td><?php echo $row['event_name']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['event_date']; ?></td>

<td><?php echo $row['event_time']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>₹<?php echo $row['price']; ?></td>



<td class="action-buttons">

<a href="edit_event.php?id=<?php echo $row['id']; ?>"
class="edit-btn">
✏ Edit
</a>

<a href="#"
class="delete-btn"
data-id="<?php echo $row['id']; ?>">
🗑 Delete
</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll(".delete-btn").forEach(button=>{

button.addEventListener("click",function(e){

e.preventDefault();

let id=this.dataset.id;

Swal.fire({

title:"Delete Event?",

text:"This action cannot be undone.",

icon:"warning",

showCancelButton:true,

confirmButtonColor:"#d33",

cancelButtonColor:"#3085d6",

confirmButtonText:"Yes, Delete"

}).then((result)=>{

if(result.isConfirmed){

window.location="delete_event.php?id="+id;

}

});

});

});
</script>

<?php
include "../includes/footer.php";
?>