<?php

include("includes/db.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if($password != $confirm_password){
        echo "<script>
                alert('Passwords do not match!');
                window.location='register.php';
              </script>";
        exit();
    }

    // Check if email already exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$check);

    if(mysqli_num_rows($result)>0){

        echo "<script>
                alert('Email already exists!');
                window.location='register.php';
              </script>";
        exit();

    }

    // Encrypt password
    $hashedPassword = password_hash($password,PASSWORD_DEFAULT);

    // Insert data
    $sql = "INSERT INTO users(fullname,email,mobile,password)
            VALUES('$fullname','$email','$mobile','$hashedPassword')";

    if(mysqli_query($conn,$sql)){

        echo "<script>
                alert('Registration Successful');
                window.location='login.php';
              </script>";

    }else{

        echo "Error : ".mysqli_error($conn);

    }

}

?>