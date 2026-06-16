<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://fonts.googleapis.com/css2?family=Amiri&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>shop online</title>
     <link rel="stylesheet" href="index.css">
     <style>
       body{font-family: Arial, Helvetica, sans-serif;}
       body{
            background-color: #f8f9fa;
        }
        .main{
            max-width: 400px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        label.upload-label{
            cursor: pointer;
        }
     </style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center min-vh-100" ">
    <div class="main text-center">

        <form method="POST" enctype="multipart/form-data">
            <h2 class="mb-4">Web Site Shop Online</h2>

            <img src="images.png" class="img-fluid mb-3" width="200">

            <input type="text" name="name" class="form-control mb-3" placeholder="Product Name" required>

            <input type="text" name="price" class="form-control mb-3" placeholder="Product Price" required>

            <input type="file" id="file" name="image" class="d-none">
            <label for="file" class="btn btn-outline-secondary w-100 mb-3 upload-label">
                Upload Image
            </label>

            <button type="submit" name="uploud" class="btn btn-primary w-100 mb-3">
                Upload Product
            </button>

            <a href="adminproducts.php" class="text-decoration-none">
                Show All Products
            </a>
        </form>

        <p class="mt-4 text-muted small">
            Developed by <strong>Anas Tarek</strong>
        </p>

    </div>
</div>
</body>
</html>
<?php
include('db.php');

if(isset($_POST['uploud'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['image'];
    $image_location = $_FILES['image']['tmp_name'];
    $image_name = $_FILES['image']['name'];
    $image_up = "image/".$image_name;

    $insert = "insert into product(name,price,image) values ('$name','$price','$image_up')";
    $qu = mysqli_query($conn,$insert);

    if(move_uploaded_file($image_location,'image/'.$image_name)){
        echo "<script>alert('Product uploaded successfully ✔️')</script>";
    }else{
        echo "<script>alert('Product upload failed ❌')</script>";
    }
}
?>
