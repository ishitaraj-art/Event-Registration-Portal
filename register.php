<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Event Portal</title>

    <link rel="stylesheet" href="css/register.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>
<body>

<div class="container">

<div class="register-box">

<div class="logo">
<a href="index.html">

<i class="fa-solid fa-ticket"></i>

<h2>EventPortal</h2>

</a>

</div>

<h1>Create Account</h1>

<p>Register to get started</p>

<form action="register_process.php" method="POST">

<div class="input-box">

<label>Full Name</label>

<div class="input">

<i class="fa-regular fa-user"></i>

<input type="text"
name="fullname"
placeholder="Enter your full name"
required>

</div>

</div>

<div class="input-box">

<label>Email</label>

<div class="input">

<i class="fa-regular fa-envelope"></i>

<input type="email"
name="email"
placeholder="Enter your email"
required>

</div>

</div>

<div class="input-box">

<label>Mobile Number</label>

<div class="input">

<i class="fa-solid fa-phone"></i>

<input type="tel"
name="mobile"
placeholder="Enter your mobile number"
required>

</div>

</div>

<div class="input-box">

<label>Password</label>

<div class="input">

<i class="fa-solid fa-lock"></i>

<input type="password"
id="password"
name="password"
placeholder="Create a password"
required>

<i class="fa-regular fa-eye eye"
onclick="togglePassword('password')"></i>

</div>

</div>

<div class="input-box">

<label>Confirm Password</label>

<div class="input">

<i class="fa-solid fa-lock"></i>

<input type="password"
id="confirmPassword"
name="confirm_password"
placeholder="Confirm password"
required>

<i class="fa-regular fa-eye eye"
onclick="togglePassword('confirmPassword')"></i>

</div>

</div>

<div class="terms">

<label>

<input type="checkbox" required>

I agree to the Terms & Conditions

</label>

</div>

<button type="submit">

Register

</button>

<p class="login">

Already have an account?

<a href="login.php">

Login

</a>

</p>

</form>

</div>

</div>

<script>

function togglePassword(id){

const input=document.getElementById(id);

if(input.type==="password"){

input.type="text";

}else{

input.type="password";

}

}

</script>

</body>
</html>