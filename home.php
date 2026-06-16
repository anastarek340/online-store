<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Home - Shop Online</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
  body { font-family: Arial, Helvetica, sans-serif; margin:0; padding:0; background: #0d6efd; color: white; }
  

  .cover-container { min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 0 20px; }
  .cover-container h1 { font-size: 3rem; font-weight: bold; margin-bottom: 20px; }
  .cover-container p { font-size: 1.5rem; margin-bottom: 30px; }


  .btn-home { padding: 15px 30px; font-size: 1.2rem; margin: 10px; border-radius: 50px; transition: transform 0.3s, box-shadow 0.3s; }
  .btn-home:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.3); }


  footer { padding: 20px 0; text-align: center; color: white; }
  footer a { color: white; text-decoration: underline; }
</style>
</head>
<body>


<header>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.html">Shop Online</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto fw-semibold">
         <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="product.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">about</a></li>
        <li class="nav-item"><a class="nav-link" href="admin.php">admin</a></li>
      </ul>
    </div>
  </div>
</nav>

</header>

<!-- Cover / Banner -->
<div class="cover-container">
  <h1>Welcome to Shop Online</h1>
  <p>Discover amazing products and manage your shop easily.</p>
  <div>
    <a href="about.php" class="btn btn-light btn-home text-primary fw-bold">Learn More</a>
    <a href="product.php" class="btn btn-success btn-home fw-bold">Shopping</a>
  </div>
</div>

<!-- Footer -->
<footer>
  &copy; 2025 Shop Online. Developed by <strong>Anas Tarek</strong>.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
