<?php
session_start();
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin')
        header('Location: admin/dashboard.php');
    if ($_SESSION['role'] == 'employee')
        header('Location: employee/dashboard.php');
    if ($_SESSION['role'] == 'employer')
        header('Location: employer/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hi-TechLink Job Portal</title>

<link rel="shortcut icon" href="assets/images/hitechjobslogo.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#f8f9fa;
    padding-top:80px;
}
.hero-section{
    background:
    linear-gradient(rgba(0,0,0,0.35),rgba(0,0,0,0.35)),
    url("https://github.com/TechSphere111/STE/blob/main/singaporejobportal2.jpeg?raw=true");
    background-size:cover;
    background-position:center;
    height:80vh;
    display:flex;
    align-items:center;
    text-align:center;
    color:#fff;
}
.hero-title{
    font-size:3.2rem;
    font-weight:800;
}
.hero-subtitle{
    font-size:1.1rem;
    opacity:.9;
}
.glass-card{
    background:rgba(255,255,255,.9);
    border-radius:20px;
    box-shadow:0 8px 30px rgba(0,0,0,.12);
}
.map-frame{
    width:100%;
    height:100%;
    min-height:420px;
    border:0;
    border-radius:20px;
}
footer{
    background:#343a40;
    color:#fff;
    padding:30px 0;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
<div class="container">
<a class="navbar-brand d-flex align-items-center" href="#">
<img src="assets/images/hitechjobslogo.png" height="45" class="me-2">
<span style="font-weight:800;
background:linear-gradient(45deg,#ff00cc,#3333ff);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;">
Hi-TechLink Job Portal
</span>
</a>

<div class="ms-auto">
<a href="login.php" class="btn btn-outline-primary rounded-pill px-4 me-2">Login</a>
<a href="register/register.php" class="btn btn-primary rounded-pill px-4">Register</a>
</div>
</div>
</nav>

<!-- HERO -->
<header class="hero-section">
<div class="container">
<h1 class="hero-title">Find the Career You Deserve</h1>
<p class="hero-subtitle">Connecting top talent with trusted employers</p>
<div class="mt-4">
<a href="login.php" class="btn btn-primary btn-lg rounded-pill me-3">Job Seeker</a>
<a href="register/register.php" class="btn btn-outline-light btn-lg rounded-pill">Post a Job</a>
</div>
</div>
</header>

<!-- CONTACT + MAP -->
<section class="py-5" id="contact">
<div class="container">
<h2 class="text-center fw-bold mb-5">Contact Us</h2>

<div class="row g-4 align-items-stretch">

<!-- LEFT : CONTACT -->
<div class="col-lg-6">
<div class="glass-card p-4 h-100">

<div class="d-flex align-items-center mb-3">
<img src="assets/images/hitechjobslogo.png" height="60" class="me-3">
<div>
<h5 class="fw-bold text-primary mb-0">HI-TECHLINK INTERNATIONAL PTE. LTD.</h5>
<small class="text-muted">Employment & Recruitment Services</small>
</div>
</div>

<hr>

<p class="fw-bold mb-1">Managing Director</p>
<p class="mb-0"><strong>SAMSON</strong></p>
<p class="text-muted">A.M.I.E (MECH) – London, B.Sc (CSc)</p>

<div class="row mt-3">
<div class="col-md-6">
<p class="fw-bold mb-1">📞 Phone</p>
<p class="mb-0">+65 9348 9177</p>
<p>+65 9613 3382</p>
</div>

<div class="col-md-6">
<div class="bg-success bg-opacity-10 rounded-4 p-3">
<p class="fw-bold text-success mb-2">💬 WhatsApp</p>
<p class="mb-1">+65 9177 0732</p>
<p class="mb-0">+65 9624 6946</p>
</div>
</div>
</div>

<p class="fw-bold mb-1 mt-3">📧 Email</p>
<p class="mb-0">hitechlinkenquiry@gmail.com</p>
<p>samson.hitechlink@gmail.com</p>

<p class="fw-bold mb-1 mt-3">📍 Address</p>
<p>
92A Syed Alwi Road #02-03,<br>
Singapore – 207668
</p>

<p class="text-muted small mb-0">MOM Licence: <strong>06C4239</strong></p>

</div>
</div>

<!-- RIGHT : MAP -->
<div class="col-lg-6">
<iframe
class="map-frame"
src="https://www.google.com/maps?q=92A%20Syed%20Alwi%20Road%20Singapore&output=embed"
allowfullscreen=""
loading="lazy">
</iframe>
</div>

</div>
</div>
</section>

<!-- FOOTER -->
<footer>
<div class="container text-center">
<p class="mb-0">&copy; 2025 Hi-TechLink Job Portal. All Rights Reserved.</p>
</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
