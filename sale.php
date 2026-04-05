<?php 
include 'config.php'; 
session_start();

$user_id = 1; // সাময়িকভাবে ১ ধরা হয়েছে, লগইন সিস্টেম থাকলে সেশন থেকে আসবে

// কার্ট কাউন্ট আপডেট
$cart_count_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
$cart_rows_number = mysqli_num_rows($cart_count_query);

$message = "";
if(isset($_POST['add_to_cart'])){
   $p_name = $_POST['product_name'];
   $p_price = $_POST['product_price'];
   $p_image = $_POST['product_image'];
   $p_qty = 1;

   $check_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE name = '$p_name' AND user_id = '$user_id'");

   if(mysqli_num_rows($check_cart) > 0){
      $message = "item already in cart";
   } else {
      mysqli_query($conn, "INSERT INTO `cart`(user_id, name, price, image, quantity) VALUES('$user_id', '$p_name', '$p_price', '$p_image', '$p_qty')");
      // কার্ট কাউন্ট রিফ্রেশ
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
   <title>Exclusive Sale - VELA Store</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
      :root { --navy: #001f3f; --teal: #008080; --red: #d63031; --light-bg: #f4f7f8; }
      * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

      header { position: sticky; top: 0; z-index: 1000; background: #fff; border-bottom: 1px solid #eee; }
      .top-navy-bar { height: 30px; background: var(--navy); width: 100%; }
      .header-top { padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
      .logo h1 { letter-spacing: 4px; color: var(--navy); font-weight: 600; }
      nav { padding-bottom: 15px; display: flex; justify-content: center; gap: 20px; font-size: 13px; text-transform: uppercase; }
      nav a { text-decoration: none; color: #333; font-weight: 500; }

      /* Sale Banner */
      .sale-header { background: var(--red); color: #fff; padding: 50px 8%; text-align: center; margin-bottom: 40px; }
      .sale-header h2 { text-transform: uppercase; letter-spacing: 5px; font-size: 32px; }
      .sale-header p { margin-top: 10px; opacity: 0.9; font-weight: 300; }

      /* Grid System */
      .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; padding: 0 8% 60px; }
      .p-card { background: #fff; padding: 15px; text-align: center; border: 1px solid #eee; position: relative; transition: 0.3s; }
      .p-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
      
      .sale-badge { position: absolute; top: 10px; left: 10px; background: var(--red); color: white; padding: 5px 12px; font-size: 10px; font-weight: 600; border-radius: 20px; z-index: 1; }

      .p-card a { text-decoration: none; color: inherit; }
      .p-card img { width: 100%; height: 320px; object-fit: cover; margin-bottom: 15px; }
      .p-card h3 { margin-bottom: 5px; font-size: 15px; font-weight: 400; }
      .p-card .price { font-weight: 600; color: var(--red); margin-bottom: 15px; font-size: 18px; }
      
      .add-btn { width: 100%; padding: 12px; background: var(--navy); color: #fff; border: none; cursor: pointer; font-size: 12px; font-weight: 600; letter-spacing: 1px; transition: 0.3s; }
      .add-btn:hover { background: var(--teal); }

      /* Messages */
      .added-msg { color: #27ae60; font-size: 12px; display: block; margin-top: 8px; font-weight: 600; }
      .already-msg { color: #e67e22; font-size: 12px; display: block; margin-top: 8px; }

      .cart-icon-container { position: relative; display: inline-block; }
      .cart-badge { position: absolute; top: -8px; right: -10px; background: var(--teal); color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; font-weight: bold; }

      footer { background: var(--navy); color: #fff; padding: 60px 8% 20px; }
      .footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; }
      .footer-box h3 { font-size: 14px; margin-bottom: 20px; text-transform: uppercase; }
      .footer-box ul { list-style: none; }
      .footer-box a { color: #ccc; text-decoration: none; font-size: 14px; }
      .footer-bottom { text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #1a3a5a; font-size: 12px; }
   </style>
</head>
<body>

   <header>
      <div class="top-navy-bar"></div>
      <div class="header-top">
         <a href="search.php" style="text-decoration:none; color:inherit;"><i class="fas fa-search"></i> Search</a>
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
         <a href="sale.php" style="color: var(--red); font-weight: 600;">Sale</a>
         <a href="brands.php">Brands</a>
         <a href="about.php">About</a>
         <a href="blog.php">Blog</a>
      </nav>
   </header>

   <div class="sale-header">
      <h2>SEASONAL SALE</h2>
      <p>Up to 50% off on selected items. Limited time offer!</p>
   </div>

   <section class="products-container">
      <div class="products-grid">
         <?php
            // শুধুমাত্র 'Sale' ক্যাটাগরির প্রোডাক্টগুলো ফিল্টার করা
            $select_sale_products = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'Sale' ORDER BY id DESC");
            
            if(mysqli_num_rows($select_sale_products) > 0){
               while($fetch_p = mysqli_fetch_assoc($select_sale_products)){
         ?>
         <div class="p-card">
            <span class="sale-badge">SALE</span>
            <a href="view_details.php?id=<?php echo $fetch_p['id']; ?>">
               <img src="uploaded_img/<?php echo $fetch_p['image']; ?>" alt="">
            </a>

            <form action="" method="post">
               <a href="view_details.php?id=<?php echo $fetch_p['id']; ?>">
                  <h3><?php echo $fetch_p['name']; ?></h3>
               </a>
               <p class="price">৳<?php echo $fetch_p['price']; ?></p>
               
               <input type="hidden" name="product_name" value="<?php echo $fetch_p['name']; ?>">
               <input type="hidden" name="product_price" value="<?php echo $fetch_p['price']; ?>">
               <input type="hidden" name="product_image" value="<?php echo $fetch_p['image']; ?>">
               
               <button type="submit" name="add_to_cart" class="add-btn">ADD TO CART</button>
               <?php 
                  if(isset($_POST['add_to_cart']) && $_POST['product_name'] == $fetch_p['name']){
                     $class = ($message == "item added to cart") ? "added-msg" : "already-msg";
                     echo "<span class='$class'>$message</span>";
                  }
               ?>
            </form>
         </div>
         <?php 
               }
            } else {
               echo '<div style="text-align:center; grid-column: 1/-1; padding: 80px 0;">
                        <i class="fas fa-tags" style="font-size: 50px; color: #eee; margin-bottom: 20px;"></i>
                        <p>No products are currently on sale. Check back later!</p>
                        <a href="shop_all.php" style="color:var(--teal); text-decoration:underline;">Shop All Products</a>
                     </div>';
            }
         ?>
      </div>
   </section>

   <footer>
      <div class="footer-container">
         <div class="footer-box">
            <h3>CUSTOMER SERVICE</h3>
            <ul>
               <li><a href="faq.php">FAQ</a></li>
               <li><a href="contact.php">Contact Us</a></li>
            </ul>
         </div>
         <div class="footer-box">
            <h3>INFORMATION</h3>
            <ul>
               <li><a href="about_vela.php">About Vela</a></li>
               <li><a href="terms.php">Terms of Service</a></li>
            </ul>
         </div>
         <div class="footer-box">
            <h3>STAY CONNECTED</h3>
            <div class="socials" style="display:flex; gap:15px; color:#ccc; font-size: 18px;">
               <i class="fab fa-instagram"></i><i class="fab fa-facebook-f"></i><i class="fab fa-tiktok"></i>
            </div>
         </div>
      </div>
      <div class="footer-bottom">
         <p>&copy; 2026 VELA Store. All rights reserved.</p>
      </div>
   </footer>

</body>
</html>