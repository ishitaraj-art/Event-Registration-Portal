<?php
session_start();

if(
    !isset($_SESSION['user_id']) ||
    $_SESSION['role'] != "admin"
){
    header("Location: ../login.php");
    exit();
}

include "../includes/db.php";

if(!isset($_GET['id']))
{
    header("Location: manage_events.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM events WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(!$row)
{
    die("Event not found.");
}

$updated = false;

if(isset($_POST['update']))
{
    $event_name = mysqli_real_escape_string($conn,$_POST['event_name']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $location = mysqli_real_escape_string($conn,$_POST['location']);
    $price = $_POST['price'];
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $image = $row['image'];

if($_FILES['image']['name']!="")
{
    $image = $_FILES['image']['name'];
    $temp = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp,"../images/".$image);
}
    $sql = "UPDATE events SET

            event_name='$event_name',
            category='$category',
            event_date='$event_date',
            event_time='$event_time',
            location='$location',
            price='$price',
            description='$description',
            image='$image'

            WHERE id='$id'";

    if(mysqli_query($conn,$sql))
{
    $updated = true;
}
    }


include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main">

<h1>Edit Event</h1>

<form method="POST" enctype="multipart/form-data">

<label>Event Name</label>
<input type="text"
name="event_name"
value="<?php echo $row['event_name']; ?>"
required>

<label>Category</label>

<select name="category" required>

<option <?php if($row['category']=="Music") echo "selected"; ?>>Music</option>

<option <?php if($row['category']=="Technology") echo "selected"; ?>>Technology</option>

<option <?php if($row['category']=="Art") echo "selected"; ?>>Art</option>

<option <?php if($row['category']=="Sports") echo "selected"; ?>>Sports</option>

<option <?php if($row['category']=="Workshop") echo "selected"; ?>>Workshop</option>

<option <?php if($row['category']=="Seminar") echo "selected"; ?>>Seminar</option>

<option <?php if($row['category']=="Cultural") echo "selected"; ?>>Cultural</option>

</select>

<label>Date</label>
<input type="date"
name="event_date"
value="<?php echo $row['event_date']; ?>"
required>

<label>Time</label>
<input type="time"
name="event_time"
value="<?php echo $row['event_time']; ?>"
required>

<label>Location</label>
<input type="text"
name="location"
value="<?php echo $row['location']; ?>"
required>

<label>Price</label>
<input type="number"
name="price"
value="<?php echo $row['price']; ?>"
required>

<label>Description</label>

<textarea
name="description"
rows="5"><?php echo $row['description']; ?></textarea>

<label>Current Image</label><br>

<img src="../images/<?php echo $row['image']; ?>"
style="width:150px;height:100px;object-fit:cover;"><br><br>

<label>Change Image</label>

<input type="file" name="image" accept="image/*">

<br><br>

<button type="submit" name="update">
💾 Update Event
</button>

</form>

</div>


<?php if($updated){ ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

Swal.fire({
    icon: 'success',
    title: 'Updated!',
    text: 'Event Updated Successfully'
}).then(function(){

    window.location.href = "manage_events.php";

});

</script>
<?php } ?>
<?php
include "../includes/footer.php";
?>