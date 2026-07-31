<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("includes/db.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == "admin"){

                header("Location: admin/dashboard.php");

            }else{

                header("Location: events.php");

            }

            exit();

        }else{

            echo "
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<script>

Swal.fire({
    icon:'error',
    title:'Login Failed',
    text:'Incorrect Password',
    confirmButtonColor:'#2563eb'
}).then(() => {
    window.location='login.php';
});

</script>";
        }

    }else{

        echo "
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

<script>

Swal.fire({
    icon:'warning',
    title:'Account Not Found',
    text:'Email is not registered.',
    confirmButtonColor:'#2563eb'
}).then(() => {
    window.location='login.php';
});

</script>";
    }

}

?>