<?php
include('db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Products</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: Arial, Helvetica, sans-serif; background-color: #f8f9fa; }
    .product-card { border-radius: 15px; transition: 0.3s; }
    .product-card:hover { transform: translateY(-6px); box-shadow: 0 12px 25px rgba(0,0,0,0.15); }
    .product-img { height: 200px; object-fit: contain; background: #f8f9fa; border-top-left-radius: 15px; border-top-right-radius: 15px; }
    .product-price { color: #198754; font-weight: 600; }
    .product-actions { display: flex; justify-content: center; gap: 10px; margin-top: 10px; }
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
<div class="container mt-5">
  <h2 class="mb-4 text-center fw-bold">All Products</h2>
  <div class="row g-4 justify-content-center">

    <?php
    $select = "SELECT * FROM product";
    $res = mysqli_query($conn, $select);

    while($row = mysqli_fetch_assoc($res)){
    ?>
        <div class="col-lg-4 col-md-6 col-sm-12">
            <div class="card shadow-sm product-card d-flex flex-column h-100">
                <img src="<?php echo $row['image']; ?>" class="card-img-top product-img" alt="Product Image">
                <div class="card-body d-flex flex-column text-center">
                    <h5 class="card-title fw-bold"><?php echo $row['name']; ?></h5>
                    <p class="product-price"><?php echo $row['price']; ?> EGP</p>
                    <p class="card-text text-muted small">Short description of the product.</p>

                    <div class="product-actions mt-auto">
                        <a href="show_product.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm px-3">show</a>
                       
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
