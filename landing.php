<!DOCTYPE html>
<html>
<head>

<title>AI Dress Code Monitoring System</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>

<style>

body{
font-family:'Segoe UI',sans-serif;
scroll-behavior:smooth;
}

.hero{
background:linear-gradient(135deg,#0d6efd,#4e9cff);
color:white;
padding:120px 20px;
text-align:center;
}

.hero h1{
font-size:48px;
font-weight:bold;
}

.hero p{
font-size:20px;
}

.section{
padding:80px 20px;
}

.feature-icon{
font-size:40px;
color:#0d6efd;
margin-bottom:15px;
}

.footer{
background:#111;
color:white;
padding:30px;
text-align:center;
}

.navbar-brand{
font-weight:bold;
}

.tech-box{
padding:20px;
border-radius:10px;
background:#f8f9fa;
margin:10px;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">

<div class="container">

<a class="navbar-brand" href="#">DressCode AI</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="#home">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#features">Features</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#technology">Technology</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#contact">Contact</a>
</li>

<li class="nav-item">
<a class="btn btn-success ms-3 me-2" href="scan_ocr.php">
<i class="fa fa-camera"></i> Scan Student
</a>
</li>

<li class="nav-item">
<a class="btn btn-primary" href="login.php">
<i class="fa fa-user"></i> Admin Login
</a>
</li>

</ul>

</div>

</div>

</nav>

<!-- HERO -->

<section class="hero" id="home">

<div class="container">

<h1 data-aos="fade-up">AI Dress Code Monitoring System</h1>

<p data-aos="fade-up" data-aos-delay="200">
Smart Student ID Scanning and Violation Monitoring
</p>

<div class="mt-4">

<a href="scan_ocr.php" class="btn btn-success btn-lg me-3">

<i class="fa fa-camera"></i> Scan Student

</a>

<a href="login.php" class="btn btn-light btn-lg">

<i class="fa fa-user"></i> Admin Login

</a>

</div>

</div>

</section>

<!-- FEATURES -->

<section class="section" id="features">

<div class="container text-center">

<h2 class="mb-5">Key Features</h2>

<div class="row">

<div class="col-md-4" data-aos="fade-up">

<i class="fa fa-camera feature-icon"></i>

<h5>AI ID Scanner</h5>

<p>Automatically scans student ID cards using OCR technology.</p>

</div>

<div class="col-md-4" data-aos="fade-up" data-aos-delay="200">

<i class="fa fa-user-check feature-icon"></i>

<h5>Face Detection</h5>

<p>Detects faces on ID cards using AI computer vision.</p>

</div>

<div class="col-md-4" data-aos="fade-up" data-aos-delay="400">

<i class="fa fa-exclamation-triangle feature-icon"></i>

<h5>Violation Recording</h5>

<p>Record dress code violations instantly.</p>

</div>

<div class="col-md-4 mt-4" data-aos="fade-up">

<i class="fa fa-chart-bar feature-icon"></i>

<h5>Live Dashboard</h5>

<p>Real-time violation statistics and charts.</p>

</div>

<div class="col-md-4 mt-4" data-aos="fade-up" data-aos-delay="200">

<i class="fa fa-envelope feature-icon"></i>

<h5>Email Alerts</h5>

<p>Automatic email notification for frequent violations.</p>

</div>

<div class="col-md-4 mt-4" data-aos="fade-up" data-aos-delay="400">

<i class="fa fa-file-pdf feature-icon"></i>

<h5>PDF Reports</h5>

<p>Generate downloadable violation reports.</p>

</div>

</div>

</div>

</section>

<!-- TECHNOLOGY -->

<section class="section bg-light" id="technology">

<div class="container text-center">

<h2 class="mb-5">Technologies Used</h2>

<div class="row">

<div class="col-md-3 tech-box" data-aos="zoom-in">PHP</div>
<div class="col-md-3 tech-box" data-aos="zoom-in">MySQL</div>
<div class="col-md-3 tech-box" data-aos="zoom-in">JavaScript</div>
<div class="col-md-3 tech-box" data-aos="zoom-in">Bootstrap</div>
<div class="col-md-3 tech-box" data-aos="zoom-in">Tesseract OCR</div>
<div class="col-md-3 tech-box" data-aos="zoom-in">Face API</div>
<div class="col-md-3 tech-box" data-aos="zoom-in">Chart.js</div>
<div class="col-md-3 tech-box" data-aos="zoom-in">PHPMailer</div>

</div>

</div>

</section>

<!-- IMPORTANT NOTE -->

<section class="section">

<div class="container text-center">

<h2 class="mb-4">Important Note</h2>

<p>

If a student does not carry an ID card, the administrator can manually search the student using the <b>Search Student</b> feature and record a violation such as <b>No ID Card</b>.

</p>

</div>

</section>

<!-- CONTACT -->

<section class="section bg-light" id="contact">

<div class="container text-center">

<h2 class="mb-4">Contact</h2>

<p><b>Developer:</b> Pottireddygari Surendhra</p>

<p><b>Email:</b> 22155cme055@gmail.com</p>

</div>

</section>

<!-- FOOTER -->

<div class="footer">

<p>© 2026 AI Dress Code Monitoring System</p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init();
</script>

</body>
</html>