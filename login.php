<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | Event Portal</title>

<link rel="stylesheet" href="css/login.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="container">

<div class="login-box">


<div class="logo">

<a href="index.html">

<i class="fa-solid fa-ticket"></i>

<h2>EventSphere</h2>

</a>

</div>

<h1>Welcome Back</h1>

<p>Login to your account to continue</p>

<form action="login_process.php" method="POST">

<div class="input-box">

<label>Email</label>

<div class="input">

<i class="fa-regular fa-envelope"></i>

<input
type="email"
name="email"
placeholder="Enter your email"
required>

</div>

</div>

<div class="input-box">

<label>Password</label>

<div class="input">

<i class="fa-solid fa-lock"></i>

<input
type="password"
id="password"
name="password"
placeholder="Enter your password"
required>

<i class="fa-regular fa-eye eye" onclick="togglePassword()"></i>

</div>

</div>

<div class="options">

<label>
<input type="checkbox">
Remember Me
</label>

<a href="#">Forgot Password?</a>

</div>

<button type="submit">
Login
</button>

<p class="register">
Don't have an account?
<a href="register.php">Register</a>
</p>

</form>

</div>

</div>

<script>

function togglePassword(){

let password=document.getElementById("password");

if(password.type==="password"){
password.type="text";
}
else{
password.type="password";
}

}

</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>