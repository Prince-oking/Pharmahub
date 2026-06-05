<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Search Medicines</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />
    <link rel="stylesheet" href="style.css" />
  </head>

  <body>
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
      <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="index.html">
          <img src="images/logo.png" alt="Pharmacare Hub Logo" class="navbar-logo me-2" />
          Pharmacare Hub
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navMenu"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
          <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contact Us</a></li>
            <li class="nav-item ms-3">
              <a class="btn btn-main" href="shop.html">Shop</a>
            </li>
            <li class="nav-item ms-3" id="loginBtnContainer">
              <button class="btn btn-outline-light" id="loginBtn">Login</button>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <section class="py-5 text-center bg-light border-bottom">
      <div class="container">
        <h1 class="fw-bold mb-3">Search for Medicines</h1>
        <p class="text-muted mb-4">Find available medicines in pharmacies near your location</p>

        <form id="searchForm" class="row g-2 justify-content-center">
          <div class="col-md-6">
            <input
              type="text"
              id="medicineInput"
              class="form-control form-control-lg"
              placeholder="Enter medicine name..."
              required
            />
          </div>
          <div class="col-md-2">
            <button type="submit" class="btn btn-main w-100 btn-lg">
              <i class="bi bi-search me-2"></i>Search
            </button>
          </div>
        </form>
      </div>
    </section>

    <section class="container my-5">
      <div class="row">
        <div class="col-lg-8 mb-4 mb-lg-0">
          <div
            id="pharmacyMap"
            style="
              height: 420px;
              border-radius: 15px;
              box-shadow: 0 4px 10px rgba(0, 0, 0, 0.07);
            "
          ></div>
        </div>

        <div class="col-lg-4">
          <div class="card h-100 shadow-sm border-0">
            <div class="card-body">
              <h5 class="card-title mb-3 fw-semibold">
                Nearby Pharmacies
              </h5>
              <ul id="pharmacyList" class="list-group list-group-flush">
              </ul>
              <div class="mt-3">
                <small class="text-muted">
                  * Showing pharmacies by distance and stock level.
                </small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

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
              <a href="#" class="social-icon"
                ><i class="bi bi-instagram"></i
              ></a>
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
              <li>
                <i class="bi bi-geo-alt-fill"></i>
                <span>123 Healthcare Street, Panabo City, Mindanao</span>
              </li>
              <li>
                <i class="bi bi-telephone-fill"></i>
                <span>+63 123 456 7890</span>
              </li>
              <li>
                <i class="bi bi-envelope-fill"></i>
                <span>info@pharmacarehub.com</span>
              </li>
              <li>
                <i class="bi bi-clock-fill"></i>
                <span>Mon - Sat: 8:00 AM - 8:00 PM</span>
              </li>
            </ul>
          </div>
        </div>

        <div class="footer-bottom">
          <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
              <p class="mb-0">
                &copy; 2025 Pharmacare Hub. All rights reserved.
              </p>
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
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
      const pharmacies = [
        { name: "Mercury Drug (Panabo NHwy)", lat: 7.3100, lng: 125.6820, stock: 12 },
        { name: "Cris Lou Pharmacy (Main)", lat: 7.3055, lng: 125.6855, stock: 3 },
        { name: "Generika Pharmacy (DDN)", lat: 7.3070, lng: 125.6830, stock: 0 },
        { name: "HB1 Pharmacy (Santo Niño)", lat: 7.3090, lng: 125.6860, stock: 7 },
      ];

      const fallbackLat = 7.30806, fallbackLng = 125.68417;
      const map = L.map("pharmacyMap").setView([fallbackLat, fallbackLng], 14);

      L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: "© OpenStreetMap",
      }).addTo(map);

      function addUserMarker(lat, lng) {
        L.marker([lat, lng], {
          icon: L.icon({
            iconUrl: "https://cdn-icons-png.flaticon.com/512/149/149060.png",
            iconSize: [35, 35],
            iconAnchor: [17, 34],
          }),
        })
          .addTo(map)
          .bindPopup("📍 You are here")
          .openPopup();
      }

      function showPharmacies(pharmacies) {
        const list = document.getElementById("pharmacyList");
        list.innerHTML = "";

        pharmacies.forEach((ph) => {
          let color, stockText;
          if (ph.stock > 7) {
            color = "green"; stockText = `${ph.stock} in stock`;
          } else if (ph.stock > 0) {
            color = "orange"; stockText = `${ph.stock} low`;
          } else {
            color = "red"; stockText = "Out of stock";
          }

          const circle = L.circleMarker([ph.lat, ph.lng], {
            radius: 10,
            fillColor: color,
            color: "#333",
            weight: 1,
            fillOpacity: 0.9,
          }).addTo(map);

          circle.bindPopup(`<b>${ph.name}</b><br>${stockText}`);

          const li = document.createElement("li");
          li.className =
            "list-group-item d-flex justify-content-between align-items-center";
          li.innerHTML = `
            <div>
              <strong>${ph.name}</strong><br />
              <small>Distance: ~1km</small>
            </div>
            <span class="badge bg-${color === "green" ? "success" : color === "orange" ? "warning" : "danger"} rounded-pill">
              ${stockText}
            </span>
          `;
          list.appendChild(li);
        });
      }

      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
          (pos) => {
            const lat = pos.coords.latitude, lng = pos.coords.longitude;
            addUserMarker(lat, lng);
            showPharmacies(pharmacies);
          },
          () => {
            addUserMarker(fallbackLat, fallbackLng);
            showPharmacies(pharmacies);
          }
        );
      } else {
        addUserMarker(fallbackLat, fallbackLng);
        showPharmacies(pharmacies);
      }
    </script>
  </body>
</html>
