<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Amiri&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<style>
     body{font-family: Arial, Helvetica, sans-serif;}
       body{
            background-color: #f8f9fa;
        }
.product-col {
    display: flex;
    justify-content: center;
}

.product-card {
    width: 18rem;
    border-radius: 15px;
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

.product-img {
    height: 200px;
    object-fit: contain;
    background: #f8f9fa;
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
}

.product-price {
    color: #198754;
    font-weight: 600;
}

.product-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

</style>
<body>
     <div class="container-fluid mt-5">
        <div class="row justify-content-center g-4">
    <?php
    include('db.php');
    $select = "select * from product";
    $res = mysqli_query($conn,$select);
    while($row = mysqli_fetch_array($res)){ 
      echo "<div class='col-lg-4 col-md-6 col-sm-12 mb-4 product-col'>
    <div class='card shadow-sm border-0 product-card'>

        <img src='" . $row['image'] . "'
             class='card-img-top product-img'
             alt='Product Image'>

        <div class='card-body text-center d-flex flex-column'>

            <h5 class='card-title fw-bold'>
                " . $row['name'] . "
            </h5>

            <p class='product-price'>
                " . $row['price'] . " EGP
            </p>

            <p class='card-text text-muted small'>
                Short description of the product.
            </p>

            <div class='mt-auto product-actions'>
                <a href='edit.php?id=" . $row['id'] . "'
                   class='btn btn-outline-primary btn-sm px-3'>
                   ✏ Edit
                </a>

                <a href='delete.php?id=" . $row['id'] . "'
                   class='btn btn-outline-danger btn-sm px-3'
                   onclick=\"return confirm('Are you sure you want to delete this product?');\">
                   🗑 Delete
                </a>
            </div>

        </div>
    </div>
</div>";
    }
    
    
 
    ?>
</div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>