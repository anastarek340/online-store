<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home - Shop Online</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { font-family: Arial, Helvetica, sans-serif; background-color: #f8f9fa; }
    .home-container {
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        gap: 20px;
        text-align: center;
    }
    .home-container h1 { font-size: 2.5rem; font-weight: bold; margin-bottom: 20px; }
    .home-btn { width: 200px; padding: 15px; font-size: 1.1rem; }
</style>
</head>
<body>

<div class="container home-container">
    <h1>Welcome to Shop Online</h1>
    
    <a href="upload.php" class="btn btn-primary home-btn">Upload Product</a>
    <a href="adminproducts.php" class="btn btn-success home-btn">Show Products</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
