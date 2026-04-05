<?php include 'config.php'; session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Search Products | VELA</title>
   <link rel="stylesheet" href="style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
   <?php include 'header.php'; // যদি হেডার আলাদা ফাইল করে থাকো, নাহলে ইনডেক্স থেকে কপি করবে ?>
   <section class="product-section">
      <h2 class="title">Search Products</h2>
      <form action="" method="post" style="text-align:center; margin-bottom: 50px;">
         <input type="text" name="search_box" placeholder="search products..." style="padding:12px; width:300px; border:1px solid #ddd;">
         <input type="submit" name="submit" value="Search" class="add-btn" style="width:100px; padding:13px;">
      </form>
      <div class="products-grid">
      <?php
         if(isset($_POST['submit'])){
            $search_item = $_POST['search_box'];
            $select_products = mysqli_query($conn, "SELECT * FROM `products` WHERE name LIKE '%{$search_item}%'");
            if(mysqli_num_rows($select_products) > 0){
               while($fetch_product = mysqli_fetch_assoc($select_products)){
      ?>
         <div class="p-card">
            <img src="uploaded_img/<?php echo $fetch_product['image']; ?>" alt="">
            <h3><?php echo $fetch_product['name']; ?></h3>
            <p class="price">৳<?php echo $fetch_product['price']; ?></p>
            <button class="add-btn">ADD TO CART</button>
         </div>
      <?php } } else { echo '<p class="empty">No product found!</p>'; } } ?>
      </div>
   </section>
</body>
</html>