<?php 
include 'config.php'; 
session_start();

// স্ট্যাটিক 1-এর বদলে সেশন থেকে ইউজার আইডি নেওয়া হচ্ছে
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; 

// URL থেকে প্রোডাক্ট আইডি (ID) নেওয়া
if(isset($_GET['id'])){
   $p_id = mysqli_real_escape_string($conn, $_GET['id']);
} else {
   header('location:index.php');
   exit();
}

// কার্ট কাউন্ট
$cart_rows_number = 0;
if($user_id != ''){
   $cart_count_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
   $cart_rows_number = mysqli_num_rows($cart_count_query);
}

$message = "";
if(isset($_POST['add_to_cart'])){
   // যদি লগইন না থাকে, কার্টে অ্যাড করতে দিলে লগইন পেজে পাঠাবে
   if($user_id == ''){
      header('location:login.php');
      exit();
   }

   $p_name = $_POST['product_name'];
   $p_price = $_POST['product_price'];
   $p_image = $_POST['product_image'];
   $p_qty = $_POST['product_quantity'];

   $check_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$p_name' AND user_id = '$user_id'");

   if(mysqli_num_rows($check_cart) > 0){
      $message = "item already in cart";
   } else {
      mysqli_query($conn, "INSERT INTO `cart`(user_id, name, price, image, quantity) VALUES('$user_id', '$p_name', '$p_price', '$p_image', '$p_qty')");
      $cart_count_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
      $cart_rows_number = mysqli_num_rows($cart_count_query);
      $message = "item added to cart";
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Product Details - VELA Store</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      /* --- Index.php-এর সাথে হুবহু স্টাইল শিট --- */
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
      :root { --navy: #001f3f; --teal: #008080; --light-bg: #f4f7f8; }
      * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

      header { position: sticky; top: 0; z-index: 1000; background: #fff; border-bottom: 1px solid #eee; }
      .top-navy-bar { height: 30px; background: var(--navy); width: 100%; }
      .header-top { padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
      .logo h1 { letter-spacing: 4px; color: var(--navy); font-weight: 600; }
      .user-icons i { margin-left: 15px; cursor: pointer; }
      nav { padding-bottom: 15px; display: flex; justify-content: center; gap: 20px; font-size: 13px; text-transform: uppercase; }
      nav a { text-decoration: none; color: #333; font-weight: 500; }

      /* Details Page Specific Styling */
      .details-container { display: flex; flex-wrap: wrap; gap: 50px; padding: 60px 8%; align-items: flex-start; min-height: 70vh; }
      .image-box { flex: 1; min-width: 350px; border: 1px solid #eee; background: #f9f9f9; padding: 20px; text-align: center; }
      .image-box img { width: 100%; max-height: 550px; object-fit: contain; }

      .content-box { flex: 1; min-width: 350px; }
      .content-box h2 { font-size: 32px; color: var(--navy); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
      .content-box .price { font-size: 26px; color: var(--teal); font-weight: 600; margin-bottom: 25px; }
      .content-box .description { line-height: 1.8; color: #555; margin-bottom: 30px; border-top: 1px solid #eee; padding-top: 20px; }
      
      .qty-selection { margin-bottom: 25px; display: flex; align-items: center; gap: 15px; }
      .qty-selection input { width: 70px; padding: 10px; border: 1px solid #ddd; text-align: center; font-weight: 600; }
      
      .add-btn { width: 100%; max-width: 300px; padding: 15px; background: var(--navy); color: #fff; border: none; cursor: pointer; font-weight: 600; letter-spacing: 1px; transition: 0.3s; }
      .add-btn:hover { background: #003366; }
      .added-msg { color: #27ae60; font-size: 14px; display: block; margin-top: 10px; font-weight: 600; }
      .already-msg { color: #e67e22; font-size: 14px; display: block; margin-top: 10px; }

      /* Footer Styling (Same as Index) */
      footer { background: var(--navy); color: #fff; padding: 60px 8% 20px; margin-top: 80px; }
      .footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; }
      .footer-box h3 { font-size: 14px; margin-bottom: 20px; text-transform: uppercase; }
      .footer-box ul { list-style: none; }
      .footer-box ul li { margin-bottom: 12px; padding-left: 20px; position: relative; }
      .footer-box ul li::before { content: "•"; position: absolute; left: 0; }
      .footer-box a { color: #ccc; text-decoration: none; font-size: 14px; }
      .newsletter { display: flex; border-bottom: 1px solid #444; margin: 20px 0; }
      .newsletter input { background: transparent; border: none; color: #fff; padding: 10px; width: 100%; outline: none; }
      .newsletter button { background: var(--teal); border: none; color: #fff; padding: 10px 20px; cursor: pointer; }
      .footer-bottom { text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #1a3a5a; font-size: 12px; }

      .cart-icon-container { position: relative; display: inline-block; }
      .cart-badge { position: absolute; top: -8px; right: -10px; background: var(--teal); color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; font-weight: bold; }
   </style>
</head>
<body>

   <header>
      <div class="top-navy-bar"></div>
      <div class="header-top">
         <a href="search.php" class="search" style="text-decoration:none; color:inherit;">
            <i class="fas fa-search"></i> Search
         </a>
         <div class="logo"><a href="index.php" style="text-decoration:none; color:inherit;"><h1>VELA</h1></a></div>
         <div class="user-icons">
            <a href="profile.php" style="color:inherit;"><i class="far fa-user"></i></a>
            <a href="wishlist.php" style="color:inherit;"><i class="far fa-heart"></i></a>
            <a href="cart.php" class="cart-icon-container" style="color:inherit;">
                <i class="fas fa-shopping-bag"></i>
                <span class="cart-badge"><?php echo $cart_rows_number; ?></span>
            </a>
         </div>
      </div>
      <nav>
         <a href="shop_all.php">Shop All</a>
         <a href="new_arrivals.php">New Arrivals</a>
         <a href="sale.php">Sale</a>
         <a href="brands.php">Brands</a>
         <a href="about.php">About</a>
         <a href="blog.php">Blog</a>
      </nav>
   </header>

   <section class="details-container">
      <?php
         $select_product = mysqli_query($conn, "SELECT * FROM `products` WHERE id = '$p_id'");
         if(mysqli_num_rows($select_product) > 0){
            while($fetch_product = mysqli_fetch_assoc($select_product)){
      ?>
      <div class="image-box">
         <img src="uploaded_img/<?php echo $fetch_product['image']; ?>" alt="">
      </div>

      <div class="content-box">
         <form action="" method="post">
            <h2><?php echo $fetch_product['name']; ?></h2>
            <p class="price">৳<?php echo $fetch_product['price']; ?></p>
            
            <div class="description">
               <h4 style="margin-bottom:10px; color:#333;">PRODUCT DESCRIPTION</h4>
               <p><?php echo isset($fetch_product['details']) ? $fetch_product['details'] : "This premium item from VELA features high-quality fabric and contemporary design, ensuring both comfort and elegance for any occasion."; ?></p>
            </div>

            <div class="qty-selection">
               <span>QUANTITY:</span>
               <input type="number" name="product_quantity" value="1" min="1">
            </div>

            <input type="hidden" name="product_name" value="<?php echo $fetch_product['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $fetch_product['price']; ?>">
            <input type="hidden" name="product_image" value="<?php echo $fetch_product['image']; ?>">

            <button type="submit" name="add_to_cart" class="add-btn">ADD TO CART</button>
            
            <?php 
               if($message != ""){
                  $class = ($message == "item added to cart") ? "added-msg" : "already-msg";
                  echo "<span class='$class'><i class='fas fa-info-circle'></i> $message</span>";
               }
            ?>
         </form>
      </div>
      <?php
            }
         } else {
            echo '<div style="text-align:center; width:100%; padding: 100px 0;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 50px; color: #ccc;"></i>
                    <p style="margin-top:20px;">Product not found!</p>
                    <a href="index.php" style="color:var(--teal);">Go back to shop</a>
                  </div>';
         }
      ?>
   </section>

   <footer>
      <div class="footer-container">
         <div class="footer-box">
            <h3>CUSTOMER SERVICE</h3>
            <ul>
               <li><a href="faq.php">FAQ</a></li>
               <li><a href="contact.php">Contact Us</a></li>
               <li><a href="shipping.php">Shipping</a></li>
               <li><a href="returns.php">Returns</a></li>
            </ul>
         </div>
         <div class="footer-box">
            <h3>INFORMATION</h3>
            <ul>
               <li><a href="about_vela.php">About Vela</a></li>
               <li><a href="careers.php">Careers</a></li>
               <li><a href="terms.php">Terms of Service</a></li>
               <li><a href="privacy.php">Privacy Policy</a></li>
            </ul>
         </div>
         <div class="footer-box">
            <h3>STAY CONNECTED</h3>
            <div class="newsletter">
               <input type="text" placeholder="Type a newsletter">
               <button><i class="fas fa-arrow-right"></i></button>
            </div>
            <div class="socials" style="display:flex; gap:15px; color:#ccc; font-size: 18px;">
               <i class="fab fa-instagram"></i><i class="fab fa-tiktok"></i>
               <i class="fab fa-facebook-f"></i><i class="fab fa-pinterest"></i>
            </div>
         </div>
      </div>
      <div class="footer-bottom">
         <p>&copy; 2026 VELA Store. All rights reserved.</p>
      </div>
   </footer>

</body>
</html>