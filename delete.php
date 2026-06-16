<?php
include('db.php');

$id = $_GET['id'];
    $delete = "delete from product where id='$id'";
     mysqli_query($conn,$delete);
     header('location:adminproducts.php');
     ?>