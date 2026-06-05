<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>View Prescriptions</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light" style="font-family: 'Poppins', sans-serif;">

  <nav class="navbar navbar-expand-lg navbar-dark py-3">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center" href="index.html">
        <img src="images/logo.png" alt="Pharmacare Hub Logo" class="navbar-logo me-2">
        Pharmacare Hub
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="services.html">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="resources.html">Contact Us</a></li>
          <li class="nav-item ms-3"><a class="btn btn-main" href="shop.html">Shop</a></li>
        </ul>
      </div>
    </div>
  </nav>

<section class="py-5 text-center position-relative"
  style="background: url('images/ban.png') center/cover no-repeat;">
  <div class="container position-relative" style="z-index: 2; color: #072b4e;">
    <h1 class="fw-bold mb-2">View Your Prescriptions</h1>
    <p>Review and manage your logged medicines easily.</p>
  </div>
</section>

<div class="container my-5">
  <div class="col-lg-10 mx-auto">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
              <i class="bi bi-capsule fs-4"></i>
            </div>
            <div>
              <h5 class="fw-semibold mb-0">Amoxicillin</h5>
              <small class="text-muted">Antibiotic Medicine</small>
            </div>
          </div>
          <ul class="list-unstyled mb-4">
            <li><strong>Dosage:</strong> 500mg</li>
            <li><strong>Schedule:</strong> 3x a day</li>
            <li><strong>Start Date:</strong> 2025-09-20</li>
          </ul>
          <div class="d-flex justify-content-between">
            <a href="#" class="btn btn-sm btn-outline-primary px-3">
              <i class="bi bi-pencil-square me-1"></i>Edit
            </a>
            <a href="#" class="btn btn-sm btn-outline-danger px-3">
              <i class="bi bi-trash3 me-1"></i>Delete
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
              <i class="bi bi-capsule fs-4"></i>
            </div>
            <div>
              <h5 class="fw-semibold mb-0">Paracetamol</h5>
              <small class="text-muted">Pain Relief / Fever Reducer</small>
            </div>
          </div>
          <ul class="list-unstyled mb-4">
            <li><strong>Dosage:</strong> 500mg</li>
            <li><strong>Schedule:</strong> 2x a day</li>
            <li><strong>Start Date:</strong> 2025-09-22</li>
          </ul>
          <div class="d-flex justify-content-between">
            <a href="#" class="btn btn-sm btn-outline-primary px-3">
              <i class="bi bi-pencil-square me-1"></i>Edit
            </a>
            <a href="#" class="btn btn-sm btn-outline-danger px-3">
              <i class="bi bi-trash3 me-1"></i>Delete
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
              <i class="bi bi-capsule fs-4"></i>
            </div>
            <div>
              <h5 class="fw-semibold mb-0">Neozep</h5>
              <small class="text-muted">Relief Clogged Nose / Flu</small>
            </div>
          </div>
          <ul class="list-unstyled mb-4">
            <li><strong>Dosage:</strong> 500mg</li>
            <li><strong>Schedule:</strong> 4x a day</li>
            <li><strong>Start Date:</strong> 2025-09-22</li>
          </ul>
          <div class="d-flex justify-content-between">
            <a href="#" class="btn btn-sm btn-outline-primary px-3">
              <i class="bi bi-pencil-square me-1"></i>Edit
            </a>
            <a href="#" class="btn btn-sm btn-outline-danger px-3">
              <i class="bi bi-trash3 me-1"></i>Delete
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
              <i class="bi bi-capsule fs-4"></i>
            </div>
            <div>
              <h5 class="fw-semibold mb-0">Cetirizine</h5>
              <small class="text-muted">Relieve Sneezing / Itchy / Allergies</small>
            </div>
          </div>
          <ul class="list-unstyled mb-4">
            <li><strong>Dosage:</strong> 10mg</li>
            <li><strong>Schedule:</strong> 2x a day</li>
            <li><strong>Start Date:</strong> 2025-09-22</li>
          </ul>
          <div class="d-flex justify-content-between">
            <a href="#" class="btn btn-sm btn-outline-primary px-3">
              <i class="bi bi-pencil-square me-1"></i>Edit
            </a>
            <a href="#" class="btn btn-sm btn-outline-danger px-3">
              <i class="bi bi-trash3 me-1"></i>Delete
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


    <div class="text-center mt-5">
      <a href="log_prescription.php" class="btn btn-main fw-semibold px-4 py-2">
        <i class="bi bi-plus-circle me-1"></i>Add New Prescription
      </a>
    </div>
  </div>
</div>

  <footer class="footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <h5 class="footer-title">Pharmacare Hub</h5>
          <p class="footer-text">
            Your trusted partner for healthcare solutions. We provide quality
            medicines, wellness products, and healthcare services to keep you
            healthy.
          </p>
          <div class="social-links">
            <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-twitter"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
            <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-6">
          <h5 class="footer-title">Quick Links</h5>
          <ul class="footer-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">About Us</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Shop</a></li>
            <li><a href="#">Contact</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-6">
          <h5 class="footer-title">Services</h5>
          <ul class="footer-links">
            <li><a href="#">Prescription</a></li>
            <li><a href="#">Consultation</a></li>
            <li><a href="#">Diagnostics</a></li>
            <li><a href="#">Wellness</a></li>
            <li><a href="#">Home Delivery</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-6">
          <h5 class="footer-title">Contact Us</h5>
          <ul class="footer-contact">
            <li><i class="bi bi-geo-alt-fill"></i><span>123 Healthcare Street, Panabo City, Mindanao</span></li>
            <li><i class="bi bi-telephone-fill"></i><span>+63 123 456 7890</span></li>
            <li><i class="bi bi-envelope-fill"></i><span>info@pharmacarehub.com</span></li>
            <li><i class="bi bi-clock-fill"></i><span>Mon - Sat: 8:00 AM - 8:00 PM</span></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="row align-items-center">
          <div class="col-md-6 text-center text-md-start">
            <p class="mb-0">&copy; 2025 Pharmacare Hub. All rights reserved.</p>
          </div>
          <div class="col-md-6 text-center text-md-end">
            <a href="#" class="footer-bottom-link">Privacy Policy</a>
            <span class="mx-2">|</span>
            <a href="#" class="footer-bottom-link">Terms of Service</a>
            <span class="mx-2">|</span>
            <a href="#" class="footer-bottom-link">Cookie Policy</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
