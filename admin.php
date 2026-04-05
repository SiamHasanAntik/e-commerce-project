<?php
include 'config.php';
session_start();

// অ্যাডমিন ছাড়া অন্য কেউ যেন এই পেজ না খুলতে পারে
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
   header('location:login.php');
   exit();
};

if(isset($_POST['add_product'])){
   $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
   $p_price = $_POST['p_price'];
   $p_cat = $_POST['p_cat']; 
   $p_image = $_FILES['p_image']['name'];
   $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
   $p_image_folder = 'uploaded_img/'.$p_image;

   $insert = mysqli_query($conn, "INSERT INTO `products`(name, price, image, category) VALUES('$p_name', '$p_price', '$p_image', '$p_cat')");
   if($insert){
      move_uploaded_file($p_image_tmp_name, $p_image_folder);
      $message[] = 'Product added successfully!';
   }else{
      $message[] = 'Could not add the product';
   }
}

if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `products` WHERE id = $id");
   header('location:admin.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>VELA Admin - Products</title>
   <link rel="stylesheet" href="style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      body { background: #f4f7f8; }
      .admin-nav { background: var(--navy); padding: 15px 8%; display: flex; justify-content: space-between; align-items: center; color: #fff; }
      .admin-nav a { color: #fff; text-decoration: none; margin-left: 15px; font-size: 14px; }
      .admin-box { max-width: 600px; margin: 30px auto; background: #fff; padding: 30px; border: 1px solid #ddd; border-radius: 8px; }
      .admin-box h3 { text-align: center; margin-bottom: 20px; color: var(--navy); text-transform: uppercase; }
      input, select { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
      .btn { background: var(--navy); color: #fff; border: none; cursor: pointer; width: 100%; padding: 15px; font-weight: 600; }
      .table-container { width: 95%; margin: 20px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 5px 10px rgba(0,0,0,0.05); }
      .table { width: 100%; border-collapse: collapse; }
      .table th { background: var(--navy); color: #fff; padding: 15px; }
      .table td { padding: 15px; border-bottom: 1px solid #eee; text-align: center; }
      .delete-link { color: #e74c3c; text-decoration: none; font-weight: bold; padding: 5px 10px; border: 1px solid #e74c3c; border-radius: 4px; }
   </style>
</head>
<body>

   <div class="admin-nav">
      <h3>VELA Admin Panel</h3>
      <div>
         <a href="admin_page.php">Dashboard</a>
         <a href="admin.php">Manage Products</a>
         <a href="logout.php" style="color: #ff7675;">Logout</a>
      </div>
   </div>

   <div class="admin-box">
      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div style="background:var(--teal); color:#fff; padding:10px; margin-bottom:10px; text-align:center;">'.$msg.'</div>';
         }
      }
      ?>

      <form action="" method="post" enctype="multipart/form-data">
         <h3>Upload New Product</h3>
         <input type="text" name="p_name" placeholder="Enter Product Name" required>
         <input type="number" name="p_price" placeholder="Enter Product Price" required>
         
         <select name="p_cat" required>
            <option value="" disabled selected>Select Category</option>
            <option value="featured">Featured Product</option>
            <option value="New Arrival">New Arrival</option>
            <option value="Activewear">Activewear</option>
            <option value="Sneakers">Sneakers</option>
            <option value="Accessories">Accessories</option>
            <option value="Lifestyle">Lifestyle</option>
         </select>
         
         <input type="file" name="p_image" accept="image/png, image/jpg, image/jpeg" required>
         <input type="submit" name="add_product" value="Add Product" class="btn">
      </form>
   </div>

   <div class="table-container">
      <table class="table">
         <thead>
            <tr>
               <th>Image</th>
               <th>Name</th>
               <th>Category</th>
               <th>Price</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
            <?php
            $select = mysqli_query($conn, "SELECT * FROM `products` ORDER BY id DESC");
            if(mysqli_num_rows($select) > 0){
               while($row = mysqli_fetch_assoc($select)){
            ?>
            <tr>
               <td><img src="uploaded_img/<?php echo $row['image']; ?>" height="60" width="60" style="object-fit:cover;"></td>
               <td><?php echo $row['name']; ?></td>
               <td><?php echo $row['category']; ?></td>
               <td>৳<?php echo $row['price']; ?>/-</td>
               <td>
                  <a href="admin.php?delete=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Delete this product?');"><i class="fas fa-trash"></i> Delete</a>
               </td>
            </tr>
            <?php
               }
            } else {
               echo "<tr><td colspan='5'>No products found!</td></tr>";
            }
            ?>
         </tbody>
      </table>
   </div>

</body>
</html>