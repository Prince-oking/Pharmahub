<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Medicine Reminders</title>
  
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
      <h1 class="fw-bold mb-2">Set Your Medicine Reminders</h1>
      <p>Never miss a dose again — keep track of your medicine schedule with ease.</p>
    </div>
  </section>

<div class="container my-5">
  <div class="col-lg-10 mx-auto">
    <div class="row g-4">
      
      <!-- Left: Reminder Form -->
      <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-header bg-white border-0 pb-0">
          </div>
          <div class="card-body pt-3">
            <form action="reminders_process.php" method="POST" class="d-flex flex-column gap-3">
              
              <div>
                <label for="medicine" class="form-label fw-semibold">Medicine Name</label>
                <input type="text" class="form-control" id="medicine" name="medicine" placeholder="e.g., Paracetamol" required>
              </div>

              <div>
                <label for="time" class="form-label fw-semibold">Reminder Time</label>
                <input type="time" class="form-control" id="time" name="time" required>
              </div>

              <div>
                <label for="notes" class="form-label fw-semibold">Notes</label>
                <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="e.g., Take after meals"></textarea>
              </div>

              <button type="submit" class="btn btn-main w-100 py-2 fw-semibold mt-2">
                <i class="bi bi-alarm me-2"></i>Add Reminder
              </button>
            </form>
          </div>
        </div>
      </div>

      <!-- Right: My Reminders -->
      <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 h-100">
          <div class="card-header bg-white border-0 pb-0 d-flex justify-content-between align-items-center">
          </div>

          <div class="card-body">
            <ul class="list-group list-group-flush">
              <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                <div>
                  <h6 class="mb-1 fw-semibold">Paracetamol</h6>
                  <small class="text-muted">8:00 AM • Take after meals</small>
                </div>
                <div>
                  <a href="#" class="btn btn-sm btn-info text-white me-1">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="#" class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </li>

              <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                <div>
                  <h6 class="mb-1 fw-semibold">Ibuprofen</h6>
                  <small class="text-muted">12:00 PM • Take with water</small>
                </div>
                <div>
                  <a href="#" class="btn btn-sm btn-info text-white me-1">
                    <i class="bi bi-pencil-square"></i>
                  </a>
                  <a href="#" class="btn btn-sm btn-danger">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>


  <footer class="footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <h5 class="footer-title">Pharmacare Hub</h5>
          <p class="footer-text">
            Manage your prescriptions, set reminders, and explore trusted health resources.
            We make healthcare management simple and reliable.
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
            <li><a href="#">Reminders</a></li>
            <li><a href="#">Prescriptions</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Contact</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-6">
          <h5 class="footer-title">Support</h5>
          <ul class="footer-links">
            <li><a href="#">Help Center</a></li>
            <li><a href="#">FAQs</a></li>
            <li><a href="#">Terms</a></li>
            <li><a href="#">Privacy</a></li>
            <li><a href="#">Feedback</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-6">
          <h5 class="footer-title">Contact Us</h5>
          <ul class="footer-contact">
            <li><i class="bi bi-geo-alt-fill"></i> <span>123 Healthcare Street, Panabo City, Mindanao</span></li>
            <li><i class="bi bi-telephone-fill"></i> <span>+63 123 456 7890</span></li>
            <li><i class="bi bi-envelope-fill"></i> <span>support@pharmacarehub.com</span></li>
            <li><i class="bi bi-clock-fill"></i> <span>Mon - Sat: 8:00 AM - 8:00 PM</span></li>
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
