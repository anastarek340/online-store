<?php
include('db.php');

if(!isset($_GET['id'])){
    echo "<script>alert('No product selected!'); window.location='products.php';</script>";
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM product WHERE id = $id";
$res = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($res);

if(!$product){
    echo "<script>alert('Product not found!'); window.location='products.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $product['name']; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: Arial, Helvetica, sans-serif; background-color: #f8f9fa; }
    .product-card { max-width: 800px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 12px 25px rgba(0,0,0,0.15); }
    .product-img { width: 100%; height: 400px; object-fit: contain; border-radius: 10px; background: #f8f9fa; }
    .product-price { color: #198754; font-weight: 600; font-size: 1.5rem; }
    .btn-back { margin-top: 20px; }
</style>
</head>
<body>

<div class="container">
    <div class="product-card text-center">
        <img src="<?php echo $product['image']; ?>" alt="Product Image" class="product-img mb-4">
        <h2 class="fw-bold"><?php echo $product['name']; ?></h2>
        <p class="product-price"><?php echo $product['price']; ?> EGP</p>
        <p class="text-muted"><?php echo isset($product['description']) ? $product['description'] : 'Short description of the product.'; ?></p>
        
        <a href="product.php" class="btn btn-outline-primary btn-back">← Back to Products</a>
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
