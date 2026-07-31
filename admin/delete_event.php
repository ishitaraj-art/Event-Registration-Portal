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

if(isset($_GET['id']))
{

    $id = $_GET['id'];

    $sql = "DELETE FROM events WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {

        header("Location: manage_events.php");

    }
    else
    {

        echo "Error deleting event.";

    }

}
else
{

    header("Location: manage_events.php");

}

?>