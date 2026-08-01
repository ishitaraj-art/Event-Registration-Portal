<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Us | EventPortal</title>

<link rel="stylesheet" href="css/contact.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<header>

<div class="logo">
<i class="fa-solid fa-ticket"></i>
EventPortal
</div>

<nav>

<a href="index.html">Home</a>
<a href="events.php">Events</a>
<a href="about.php">About Us</a>
<a href="contact.php" class="active">Contact</a>

</nav>

<div class="buttons">

<a href="login.php" class="login">Login</a>

<a href="register.php" class="register">Register</a>

</div>

</header>

<section class="hero">

<h1>Contact Us</h1>

<p>We're here to help. Feel free to reach out to us anytime.</p>

</section>

<section class="contact-container">

<div class="contact-info">

<h2>Get In Touch</h2>

<p><i class="fa-solid fa-location-dot"></i> Jamshedpur, Jharkhand, India</p>

<p><i class="fa-solid fa-phone"></i> +91 9876543210</p>

<p><i class="fa-solid fa-envelope"></i> support@eventportal.com</p>

<div class="social">

<i class="fab fa-facebook"></i>
<i class="fab fa-instagram"></i>
<i class="fab fa-twitter"></i>
<i class="fab fa-linkedin"></i>

</div>

</div>

<div class="contact-form">

<h2>Send a Message</h2>

<form id="contactForm">

<input type="text" placeholder="Your Name" required>

<input type="email" placeholder="Your Email" required>

<input type="text" placeholder="Subject" required>

<textarea rows="6" placeholder="Your Message" required></textarea>

<button type="submit">
<i class="fa-solid fa-paper-plane"></i>
Send Message
</button>

</form>

</div>

</section>

<footer>

<div class="footer-box">

<h3>EventPortal</h3>

<p>Your one-stop platform for event registration and booking.</p>

</div>

<div class="footer-box">

<h3>Quick Links</h3>

<a href="index.html">Home</a>
<a href="events.php">Events</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>

</div>

<div class="footer-box">

<h3>Follow Us</h3>

<div class="social">

<i class="fab fa-facebook"></i>
<i class="fab fa-instagram"></i>
<i class="fab fa-twitter"></i>
<i class="fab fa-linkedin"></i>

</div>

</div>

</footer>

<div class="copyright">

© 2026 Event Booking Portal. All Rights Reserved.

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.getElementById("contactForm").addEventListener("submit",function(e){

e.preventDefault();

Swal.fire({

icon:"success",

title:"Message Sent!",

text:"Thank you for contacting us. We'll get back to you soon.",

confirmButtonColor:"#2563eb"

}).then(()=>{

this.reset();

});

});

</script>

</body>
</html>