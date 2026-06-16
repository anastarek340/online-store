<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: Arial, Helvetica, sans-serif; background-color: #f8f9fa; }
    .banner { background-color: #0d6efd; color: white; padding: 80px 0; text-align: center; }
    .team-member img { width: 100%; border-radius: 50%; height: 200px; object-fit: cover; }
    .footer { background-color: #343a40; color: white; padding: 20px 0; text-align: center; }
</style>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.html">Shop Online</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto fw-semibold">
         <li class="nav-item"><a class="nav-link active" href="home.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">about</a></li>
        <li class="nav-item"><a class="nav-link" href="admin.php">admin</a></li>
      </ul>
    </div>
  </div>
</nav>


<div class="banner">
  <h1>About Us</h1>
  <p>Learn more about our company and our mission.</p>
</div>

<div class="container my-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="images.png" class="img-fluid rounded shadow" alt="About Image">
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold">Our Mission</h2>
      <p class="lead">We are dedicated to providing the best online shopping experience. Our goal is to offer high-quality products with fast and reliable service.</p>
      <p>Founded in 2025, Shop Online has been serving thousands of happy customers and continues to grow every day.</p>
    </div>
  </div>
</div>

<div class="container my-5">
  <h2 class="text-center fw-bold mb-4">Our Team</h2>
  <div class="row g-4 justify-content-center">
    <div class="col-lg-3 col-md-4 col-sm-6 text-center">
      <div class="card border-0 shadow">
        <img src="images/anas.jpeg" alt="Team Member" class="team-member mb-3">
        <div class="card-body">
          <h5 class="fw-bold">Anas Tarek</h5>
          <p class="text-muted small">Founder & CEO</p>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-4 col-sm-6 text-center">
      <div class="card border-0 shadow">
        <img src="images/marketing.jfif" alt="Team Member" class="team-member mb-3">
        <div class="card-body">
          <h5 class="fw-bold">Jane Doe</h5>
          <p class="text-muted small">Marketing</p>
        </div>
      </div>
    </div>

  </div>
</div>


<div class="footer">
  &copy; 2025 Shop Online. Developed by <strong>Anas Tarek</strong>.
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
