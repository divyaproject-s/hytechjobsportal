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
    <title>Hi-Tech Link Job Portal - Find Your Dream Job</title>
    <link rel="shortcut icon" href="assets/images/hitechjobslogo.png" type="image/x-icon">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* Navbar */
        .navbar-brand {
            font-weight: 700;
            color: #007bff !important;
        }
        .navbar-brand {
            font-weight: 700;
            color: #007bff !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand img {
            height: 60px;
            width: auto;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://source.unsplash.com/1600x900/?office,working') no-repeat center center/cover;
            height: 80vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        .hero-section {
         background:
        linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url("https://images.unsplash.com/photo-1521737604893-d14cc237f11d");
        background-size: cover;
        background-position: center;
        height: 80vh;
}

        /* Buttons */
        .btn-lg-custom {
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Features */
        .feature-icon {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 15px;
        }

        .feature-card {
            transition: transform 0.3s;
            border: none;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }
        .glass-card {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
}


        /* Footer */
        footer {
            background: #343a40;
            color: white;
            padding: 40px 0;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                  <img src="assets/images/hitechjobslogo.png" alt="logo">
            Hy Tech Link Job Portal
            </a>
            <div class="d-flex">
                <a href="login.php" class="btn btn-outline-primary me-2 rounded-pill px-4">Login</a>
                <a href="register/register.php" class="btn btn-primary rounded-pill px-4 shadow-sm">Register</a>
                
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <h1 class="hero-title">Find the Career You Deserve</h1>
            <p class="hero-subtitle">Connecting top talent with the best employers. Your future starts here.</p>
            <div>
                <a href="login.php" class="btn btn-primary btn-lg btn-lg-custom me-3 shadow">Job Seeker</a>
                <a href="register/register.php" class="btn btn-outline-light btn-lg btn-lg-custom shadow">Post a Job</a>
            </div>
        </div>
    </header>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-5 fw-bold">Why Choose Us?</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card p-4 feature-card h-100 shadow-sm">
                        <div class="feature-icon">🔍</div>
                        <h5>Search Jobs</h5>
                        <p class="text-muted">Browse thousands of jobs in top companies and find the perfect match for
                            your skills.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 feature-card h-100 shadow-sm">
                        <div class="feature-icon">🏢</div>
                        <h5>Top Employers</h5>
                        <p class="text-muted">Connect directly with reputable employers who are looking for talent like
                            you.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4 feature-card h-100 shadow-sm">
                        <div class="feature-icon">🚀</div>
                        <h5>Career Growth</h5>
                        <p class="text-muted">Take the next big step in your career with opportunities that help you
                            grow.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Google Map Link -->

<!-- Popup Gallery -->
<div id="mapGallery" class="gallery-popup">
  <div class="popup-content">
    <span class="close-btn" onclick="closeGallery()"></span>

    
    <!-- Images -->
    <div class="gallery-section">
      <h2 style="text-align:center;">Gallery</h2>
      <div class="gallery-row">
       
        <img src="uploads/images/image1.jpeg" alt="Location photo 2">
      </div>
    </div>

    <!-- Videos -->
    <div class="gallery-section">
     <h4 style="text-align:center;">Videos</h4>

      <div class="gallery-row">
        <video controls>
          <source src="uploads/videos/video1.mp4" type="video/mp4">
          Your browser doesn't support video playback.
        </video>
        <video controls>
          <source src="uploads/videos/video2.mp4" type="video/mp4">
          Your browser doesn't support video playback.
        </video>
      </div>
    </div>

    <!-- Open Google Map -->
    <a href="https://maps.app.goo.gl/R2c7ySnW8MAmEKrv7" target="_blank" class="map-btn">
      Open in Google Maps
    </a>
  </div>
</div>






    <!-- Contact Section -->
    <section class="py-5 bg-light" id="contact">
    <div class="container">
        <h2 class="text-center fw-bold mb-4">Contact Us</h2>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card glass-card border-0">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-center mb-4">
                            <img src="assets/images/hitechjobslogo.png" alt="Hi Tech Link Logo" style="height:60px;" class="me-3">
                            <div>
                                <h5 class="mb-0 fw-bold text-primary">HI-TECHLINK INTERNATIONAL PTE. LTD.</h5>
                                <small class="text-muted">Employment & Recruitment Services</small>
                            </div>
                        </div>

                        <hr>

                        <h6 class="fw-bold">Managing Director</h6>
                        <p class="mb-1"><strong>SAMSON</strong></p>
                        <p class="text-muted mb-3">A.M.I.E (MECH) – London, B.Sc (CSc)</p>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="mb-1"><strong>📞 Phone</strong></p>
                                <p class="mb-0">+65 9348 9177</p>
                                <p class="mb-0">+65 9613 3382</p>
                            </div>

                           <div class="col-md-6 mb-3">
    <div class="p-3 rounded-4 shadow-sm bg-success bg-opacity-10">
        <p class="mb-2 fw-bold text-success">
            <i class="bi bi-whatsapp"></i> WhatsApp
        </p>

        <a href="https://wa.me/6591770732" target="_blank"
           class="d-flex align-items-center mb-2 text-decoration-none text-dark whatsapp-link">
            <span class="me-2 fs-5">📱</span>
            +65 9177 0732
        </a>

        <a href="https://wa.me/6596246946" target="_blank"
           class="d-flex align-items-center text-decoration-none text-dark whatsapp-link">
            <span class="me-2 fs-5">📱</span>
            +65 9624 6946
        </a>
    </div>
</div>

                        </div>

                        <p class="mb-1"><strong>📧 Email</strong></p>
                        <p class="mb-0">e.hitechlink@gmail.com</p>
                        <p class="mb-3">samson.hitechlink@gmail.com</p>

                        <p class="mb-1"><strong>📍 Address</strong></p>
                        <p class="mb-3">
                            92A Syed Alwi Road #02-03,<br>
                            Singapore 207668
                        </p>

                        <p class="text-muted small mb-0">
                            MOM Licence: <strong>06C4239</strong>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="mb-0">&copy; 2025 Hi-Tech Job Portal. All Rights Reserved.</p>
        </div>
    </footer>
<script>
function openGallery() {
  document.getElementById('mapGallery').style.display = 'block';
  document.body.style.overflow = 'hidden';
}

function closeGallery() {
  document.getElementById('mapGallery').style.display = 'none';
  document.body.style.overflow = 'auto';
}

// Close gallery when clicking outside the popup content
document.getElementById('mapGallery').addEventListener('click', function(e) {
  if (e.target === this) {
    closeGallery();
  }
});

// Close gallery with Escape key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeGallery();
  }
});
</script>

</body>


</html>