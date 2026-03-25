<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hostel Management System - Footer Fix</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Ensure the page takes full height */
    html, body {
      height: 100%;
      margin: 0;
    }
    
    /* Create a flex container to push footer to bottom */
    body {
      display: flex;
      flex-direction: column;
      background-color: #f8f9fa;
    }
    
    /* Main content area should grow to push footer down */
    .content {
      flex: 1;
      padding: 20px 0;
    }
    
    /* Footer styling - Reduced size */
    .footer {
      flex-shrink: 0;
      background-color: #212529;
      color: white;
      padding: 15px 0; /* Reduced from 25px */
      margin-top: 220px; /* footer eka pahalata ganna */
      font-size: 0.9rem; /* Slightly smaller text */
    }
    
    /* Additional styling for demo content */
    .demo-content {
      background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
      border-radius: 10px;
      padding: 30px;
      color: white;
      margin-bottom: 20px;
    }
    
    .feature-icon {
      font-size: 2.5rem;
      margin-bottom: 15px;
      color: #ffc107;
    }
    
    /* Smaller footer headings */
    .footer h5 {
      font-size: 1rem;
      margin-bottom: 12px;
    }
    
    /* Tighter spacing in footer lists */
    .footer ul.list-unstyled li {
      margin-bottom: 6px;
    }
    
    /* Smaller hr */
    .footer hr {
      margin: 15px 0; /* Reduced from mt-4 (which is 1.5rem) */
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  

  <!-- Main Content -->
 

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <h5>About Us</h5>
          <p>We provide a comprehensive hostel management solution for educational institutions, helping them manage their hostel operations efficiently.</p>
        </div>
        <div class="col-md-3">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="#" class="text-white">Home</a></li>
            <li><a href="#" class="text-white">Features</a></li>
            <li><a href="#" class="text-white">Pricing</a></li>
            <li><a href="#" class="text-white">Contact</a></li>
          </ul>
        </div>
        <div class="col-md-3">
          <h5>Contact Info</h5>
          <ul class="list-unstyled">
            <li><i class="fas fa-map-marker-alt me-2"></i> SIBA Campus, Sri Lanka</li>
            <li><i class="fas fa-phone me-2"></i> 0771234567</li>
            <li><i class="fas fa-envelope me-2"></i> info@siba.lk</li>
          </ul>
        </div>
      </div>
      <hr>
      <div class="row">
        <div class="col-md-6">
          <p class="mb-0">© 2025 Hostel Management System. All rights reserved.</p>
        </div>
        <!-- <div class="col-md-6 text-md-end">
          <p class="mb-0">Developed by SIBA Campus Student</p>
        </div> -->
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>