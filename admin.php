<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Login</title>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="main text-center p-4 bg-white rounded shadow" style="max-width:400px; width:100%;">
    
    <form method="POST">
      <h2 class="mb-4">Login</h2>

      <img src="images.png" class="img-fluid mb-3" width="120">

      
      <input type="text" name="username" class="form-control mb-3"
             placeholder="Username" required>

      
      <input type="password" name="password" class="form-control mb-3"
             placeholder="Password" required>

      <button type="submit" name="login" class="btn btn-primary w-100 mb-3">
        Login
      </button>

      <a href="home.php" class="text-decoration-none">back</a>
    </form>

    <p class="mt-4 text-muted small">
      Developed by <strong>Anas Tarek</strong>
    </p>

  </div>
</div>

<?php 
include('db.php');
if(isset($_POST['login'])){
    $Username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

   
    $query = "SELECT * FROM users WHERE username='$Username' AND password='$password'";
    $res = mysqli_query($conn, $query);

    if(mysqli_num_rows($res) > 0){
        
        header('Location: homeadmin.php');
        exit;
    } else {
        
        echo "<script>alert('Username or Password is incorrect ❌');</script>";
    }
}




?>
</body>
</html>
