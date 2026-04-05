<?php
include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){ header('location:login.php'); };

if(isset($_POST['add_product'])){
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $price = $_POST['price'];
   $category = $_POST['category'];
   $image = $_FILES['image']['name'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;

   $insert_product = mysqli_query($conn, "INSERT INTO `products`(name, category, price, image) VALUES('$name', '$category', '$price', '$image')");

   if($insert_product){
      move_uploaded_file($image_tmp_name, $image_folder);
      echo "<script>alert('Product added successfully!');</script>";
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Add Products | Admin</title>
   <link rel="stylesheet" href="style.css">
   <style>
      .add-products form{ max-width: 500px; margin: 50px auto; padding: 30px; background: #fff; border: 1px solid #ddd; }
      .box{ width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; }
   </style>
</head>
<body>
   <header>
      <div class="top-navy-bar"></div>
      <div style="padding: 20px 8%; display: flex; justify-content: space-between; align-items: center;">
         <h2>Admin <span>Panel</span></h2>
         <nav><a href="admin_page.php">Dashboard</a> | <a href="logout.php">Logout</a></nav>
      </div>
   </header>

   <section class="add-products">
      <form action="" method="post" enctype="multipart/form-data">
         <h3 class="title">Add New Product</h3>
         <input type="text" name="name" class="box" placeholder="Product Name" required>
         <input type="number" name="price" class="box" placeholder="Product Price" required>
         <select name="category" class="box">
            <option value="New Arrival">New Arrival</option>
            <option value="featured">Featured</option>
            <option value="Sale">Sale</option>
         </select>
         <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box" required>
         <input type="submit" value="Add Product" name="add_product" class="add-btn">
      </form>
   </section>
</body>
</html>