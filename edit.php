<?php
include('db.php');

$id = $name = $price = $image = "";

if(isset($_GET['id'])){
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM product WHERE id={$_GET['id']}"));
    $id = $row['id']; $name = $row['name']; $price = $row['price']; $image = $row['image'];
}

if(isset($_POST['uploud'])){
    $id = $_POST['id']; $name = $_POST['name']; $price = $_POST['price'];
    $image_up = isset($_FILES['image']) && $_FILES['image']['error']==0 ? 
                "image/".$_FILES['image']['name'] : $_POST['old_image'];
    if(isset($_FILES['image']) && $_FILES['image']['error']==0)
        move_uploaded_file($_FILES['image']['tmp_name'], $image_up);
    mysqli_query($conn, "UPDATE product SET name='$name', price='$price', image='$image_up' WHERE id=$id");
    echo "<script>alert('Product update ✔️'); window.location='adminproducts.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Shop Online</title>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center min-vh-100">
<div class="main text-center p-4 bg-white rounded shadow" style="max-width:400px;">
<form method="POST" enctype="multipart/form-data">
<h2 class="mb-4">Web Site Shop Online</h2>
<img src="<?php echo $image?:'images.png'; ?>" class="img-fluid mb-3" width="200">
<input type="text" name="name" class="form-control mb-3" placeholder="Product Name" required value="<?php echo htmlspecialchars($name); ?>">
<input type="text" name="price" class="form-control mb-3" placeholder="Product Price" required value="<?php echo htmlspecialchars($price); ?>">
<input type="file" name="image" class="d-none" id="file">
<label for="file" class="btn btn-outline-secondary w-100 mb-3">Upload Image</label>
<input type="hidden" name="id" value="<?php echo $id; ?>">
<input type="hidden" name="old_image" value="<?php echo $image; ?>">
<button type="submit" name="uploud" class="btn btn-primary w-100 mb-3">Upload Product</button>
<a href="adminproducts.php" class="text-decoration-none">Show All Products</a>
</form>
</div></div>
</body>
</html>
