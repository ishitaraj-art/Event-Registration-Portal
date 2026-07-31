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

$added = false;

if(isset($_POST['add']))
{
    $event_name = mysqli_real_escape_string($conn,$_POST['event_name']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $location = mysqli_real_escape_string($conn,$_POST['location']);
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $image = $_FILES['image']['name'];
$temp = $_FILES['image']['tmp_name'];

move_uploaded_file($temp, "../images/".$image);

    $sql = "INSERT INTO events
    (event_name,category,event_date,event_time,location,price,description,image)

    VALUES

    ('$event_name',
    '$category',
    '$event_date',
    '$event_time',
    '$location',
    '$price',
    '$description',
    '$image')";

    if(mysqli_query($conn,$sql))
{
    $added = true;
}
else
{
    echo mysqli_error($conn);
}
}

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main">

<div class="form-container">
<h2>
    <i class="fa-solid fa-calendar-plus"></i>
    Add New Event
</h2>

<p class="form-subtitle">
    Fill in the event details below to publish a new event.
</p>


<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>
<i class="fa-solid fa-signature"></i>
Event Name
</label>


<input type="text" name="event_name" placeholder="Enter event name" required>
</div>

<div class="form-group">
<label>
<i class="fa-solid fa-layer-group"></i>
Category
</label>

<select name="category" required>
<option value="">Select Category</option>
<option>Music</option>
<option>Technology</option>
<option>Art</option>
<option>Sports</option>
<option>Workshop</option>
<option>Seminar</option>
<option>Cultural</option>
</select>
</div>

<div class="row">

<div class="form-group">
<label>Event Date</label>
<input type="date" name="event_date" required>
</div>

<div class="form-group">
<label>Event Time</label>
<input type="time" name="event_time" required>
</div>

</div>

<div class="form-group">
<label>Location</label>
<input type="text" name="location" placeholder="Enter location" required>
</div>

<div class="row">

<div class="form-group">
<label>Ticket Price (₹)</label>
<input type="number" name="price" placeholder="Enter ticket price" required>
</div>

<div class="form-group">
<label>Event Image</label>
<input type="file" name="image" accept="image/*" required>
</div>

</div>

<div class="form-group">
<label>Description</label>
<textarea name="description" rows="5" placeholder="Write event description..." required></textarea>
</div>

<button class="save-btn" type="submit" name="add">
➕ Add Event
</button>

</form>

</div>

</div>

<?php if($added){ ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({
    icon: "success",
    title: "Success!",
    text: "Event Added Successfully"
}).then(function(){

    window.location.href = "manage_events.php";

});

</script>

<?php } ?>

<?php
include "../includes/footer.php";
?>