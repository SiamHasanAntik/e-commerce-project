<?php 
include 'config.php'; 
session_start();

// --- সাইট সেটিংস লোড করা ---
$settings = [];
$settings_query = mysqli_query($conn, "SELECT * FROM `site_settings`") or die('Query failed');
while($row = mysqli_fetch_assoc($settings_query)){
    $settings[$row['setting_key']] = $row['setting_value'];
}
// ------------------------

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : ''; 

$cart_rows_number = 0;
if($user_id != ''){
    $cart_count_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
    $cart_rows_number = mysqli_num_rows($cart_count_query);
}

$message = "";
if(isset($_POST['add_to_cart'])){
   if($user_id == ''){
      header('location:login.php');
      exit();
   }

   $p_name = $_POST['product_name'];
   $p_price = $_POST['product_price'];
   $p_image = $_POST['product_image'];
   $p_qty = 1;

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

$limit = 12; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$total_feat_res = mysqli_query($conn, "SELECT count(id) AS id FROM `products` WHERE category = 'featured'");
$feat_count = mysqli_fetch_all($total_feat_res, MYSQLI_ASSOC);
$total_records = $feat_count[0]['id'];
$total_pages = ceil($total_records / $limit);

$is_paged = isset($_GET['page']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title><?php echo $settings['logo_text']; ?> Store</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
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

      /* Hero Section with Transitions */
      .hero { 
        height: 80vh; 
        background-repeat: no-repeat; 
        background-position: center center; 
        background-size: cover; 
        display: flex; 
        align-items: center; 
        padding: 0 8%; 
        transition: background-image 0.5s ease-in-out;
      }
      .hero-content { background: transparent; max-width: 550px; } 
      .hero-content span { font-size: 14px; letter-spacing: 2px; color: var(--navy); font-weight: 600; }
      .hero-content h2 { font-size: 3.5rem; line-height: 1.1; margin: 15px 0; color: var(--navy); }
      .btn-hero { display: inline-block; padding: 12px 35px; background: var(--navy); color: #fff; text-decoration: none; font-weight: 600; margin-top: 20px; transition: 0.3s; }
      .btn-hero:hover { background: var(--teal); }

      .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding: 0 8%; }
      .arrow-controls { display: flex; gap: 10px; }
      .arrow-btn { width: 40px; height: 40px; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center; cursor: pointer; border-radius: 50%; transition: 0.3s; }
      .arrow-btn:hover { background: var(--navy); color: #fff; }

      .products-slider { display: flex; overflow-x: auto; scroll-behavior: smooth; gap: 30px; padding: 10px 8% 40px; scrollbar-width: none; }
      .products-slider::-webkit-scrollbar { display: none; }

      .p-card { min-width: 280px; background: #fff; padding: 15px; text-align: center; border: 1px solid #eee; position: relative; }
      .p-card img { width: 100%; height: 300px; object-fit: contain; background: #f9f9f9; margin-bottom: 15px; }

      .product-section { padding: 60px 0; }
      .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; padding: 0 8%; }

      .category-section { padding: 60px 8%; }
      .category-container { display: flex; gap: 20px; overflow-x: auto; scrollbar-width: none; }
      .cat-card { min-width: 250px; text-align: center; cursor: pointer; text-decoration: none; color: inherit; display: block; }
      .cat-card img { width: 100%; height: 350px; object-fit: cover; border-radius: 4px; transition: 0.3s; }
      .cat-card:hover img { transform: scale(1.02); }

      .title { font-size: 24px; text-transform: uppercase; letter-spacing: 2px; text-align: center; margin-bottom: 40px;}
      .add-btn { width: 100%; padding: 12px; background: var(--navy); color: #fff; border: none; cursor: pointer; font-size: 12px; }

      footer { background: var(--navy); color: #fff; padding: 60px 8% 20px; margin-top: 50px; }
      .footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; }
      .footer-box h3 { font-size: 14px; margin-bottom: 20px; }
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
      .added-msg { color: #27ae60; font-size: 12px; display: block; margin-top: 5px; font-weight: 600; }
      .already-msg { color: #e67e22; font-size: 12px; display: block; margin-top: 5px; }

      .pagination { display: flex; justify-content: center; margin-top: 40px; gap: 10px; }
      .pagination a { padding: 10px 15px; border: 1px solid var(--navy); text-decoration: none; color: var(--navy); font-weight: 600; border-radius: 4px; transition: 0.3s; }
      .pagination a.active { background: var(--navy); color: #fff; }
      .pagination a:hover:not(.active) { background: var(--teal); color: #fff; border-color: var(--teal); }
   </style>
</head>
<body>

   <header>
      <div class="top-navy-bar"></div>
      <div class="header-top">
         <a href="search.php" class="search" style="text-decoration:none; color:inherit;">
            <i class="fas fa-search"></i> Search
         </a>
         <div class="logo"><a href="index.php" style="text-decoration:none; color:inherit;"><h1><?php echo $settings['logo_text']; ?></h1></a></div>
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
         <a href="shop_all.php"><?php echo $settings['nav_1']; ?></a>
         <a href="new_arrivals.php"><?php echo $settings['nav_2']; ?></a>
         <a href="sale.php"><?php echo $settings['nav_3']; ?></a>
         <a href="brands.php"><?php echo $settings['nav_4']; ?></a>
         <a href="about.php"><?php echo $settings['nav_5']; ?></a>
         <a href="blog.php"><?php echo $settings['nav_6']; ?></a>
      </nav>
   </header>

   <?php if(!$is_paged): ?>
   <section class="hero" id="hero-slider">
      <div class="hero-content">
         <span id="hero-subtitle"><?php echo $settings['hero_subtitle']; ?></span>
         <h2 id="hero-title"><?php echo str_replace(',', ',<br>', $settings['hero_title']); ?></h2>
         <p id="hero-desc"><?php echo $settings['hero_desc']; ?></p>
         <a href="shop_all.php" class="btn-hero">SHOP NOW</a>
      </div>
   </section>

   <section class="product-section">
      <div class="section-header">
         <h2 class="title" style="margin:0; text-align:left;"><?php echo $settings['title_new_arrivals']; ?></h2>
         <div class="arrow-controls">
            <div class="arrow-btn" onclick="document.getElementById('new-arrival-slider').scrollBy({left: -300, behavior: 'smooth'})"><i class="fas fa-chevron-left"></i></div>
            <div class="arrow-btn" onclick="document.getElementById('new-arrival-slider').scrollBy({left: 300, behavior: 'smooth'})"><i class="fas fa-chevron-right"></i></div>
         </div>
      </div>
      <div class="products-slider" id="new-arrival-slider">
         <?php
         $select_new = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'New Arrival' LIMIT 20");
         while($fetch_new = mysqli_fetch_assoc($select_new)){
         ?>
         <form action="" method="post" class="p-card-form">
            <div class="p-card">
               <a href="view_details.php?id=<?php echo $fetch_new['id']; ?>">
                  <img src="uploaded_img/<?php echo $fetch_new['image']; ?>" alt="">
               </a>
               <h3><?php echo $fetch_new['name']; ?></h3>
               <p class="price">৳<?php echo $fetch_new['price']; ?></p>
               
               <input type="hidden" name="product_name" value="<?php echo $fetch_new['name']; ?>">
               <input type="hidden" name="product_price" value="<?php echo $fetch_new['price']; ?>">
               <input type="hidden" name="product_image" value="<?php echo $fetch_new['image']; ?>">
               
               <button type="submit" name="add_to_cart" class="add-btn">
                  <?php 
                     if(isset($_POST['add_to_cart']) && $_POST['product_name'] == $fetch_new['name']){
                        echo ($message == "item added to cart") ? "ITEM ADDED TO CART" : "ADD TO CART";
                     } else {
                        echo "ADD TO CART";
                     }
                  ?>
               </button>
               <?php 
                  if(isset($_POST['add_to_cart']) && $_POST['product_name'] == $fetch_new['name']){
                     $class = ($message == "item added to cart") ? "added-msg" : "already-msg";
                     echo "<span class='$class'>$message</span>";
                  }
               ?>
            </div>
         </form>
         <?php } ?>
      </div>
   </section>

   <section class="category-section">
      <div class="section-header">
         <h2><?php echo $settings['title_categories']; ?></h2>
         <div class="arrow-btn" style="cursor:pointer;"><i class="fas fa-chevron-right"></i></div>
      </div>
      <div class="category-container">
         <?php
         $select_cat = mysqli_query($conn, "SELECT * FROM `products` WHERE category NOT IN ('featured', 'New Arrival') GROUP BY category");
         while($f_cat = mysqli_fetch_assoc($select_cat)){
         ?>
         <a href="category.php?cat=<?php echo urlencode($f_cat['category']); ?>" class="cat-card">
            <img src="uploaded_img/<?php echo $f_cat['image']; ?>" alt="">
            <h4 style="margin-top:10px;"><?php echo $f_cat['category']; ?></h4>
         </a>
         <?php } ?>
      </div>
   </section>
   <?php endif; ?>

   <section class="product-section" style="background: var(--light-bg);">
      <h2 class="title"><?php echo $settings['title_featured']; ?></h2>
      <div class="products-grid">
         <?php
         $select_feat = mysqli_query($conn, "SELECT * FROM `products` WHERE category = 'featured' LIMIT $start, $limit");
         while($f_feat = mysqli_fetch_assoc($select_feat)){
         ?>
         <form action="" method="post">
            <div class="p-card">
               <a href="view_details.php?id=<?php echo $f_feat['id']; ?>">
                  <img src="uploaded_img/<?php echo $f_feat['image']; ?>" alt="">
               </a>
               <h3><?php echo $f_feat['name']; ?></h3>
               <p class="price">৳<?php echo $f_feat['price']; ?></p>
               
               <input type="hidden" name="product_name" value="<?php echo $f_feat['name']; ?>">
               <input type="hidden" name="product_price" value="<?php echo $f_feat['price']; ?>">
               <input type="hidden" name="product_image" value="<?php echo $f_feat['image']; ?>">
               
               <button type="submit" name="add_to_cart" class="add-btn">
                  <?php 
                     if(isset($_POST['add_to_cart']) && $_POST['product_name'] == $f_feat['name']){
                        echo ($message == "item added to cart") ? "ITEM ADDED TO CART" : "ADD TO CART";
                     } else {
                        echo "ADD TO CART";
                     }
                  ?>
               </button>
               <?php 
                  if(isset($_POST['add_to_cart']) && $_POST['product_name'] == $f_feat['name']){
                     $class = ($message == "item added to cart") ? "added-msg" : "already-msg";
                     echo "<span class='$class'>$message</span>";
                  }
               ?>
            </div>
         </form>
         <?php } ?>
      </div>

      <div class="pagination">
         <?php if($page > 1): ?>
            <a href="index.php?page=<?php echo $page-1; ?>"><i class="fas fa-chevron-left"></i></a>
         <?php endif; ?>

         <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <a href="index.php?page=<?php echo $i; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
         <?php endfor; ?>

         <?php if($page < $total_pages): ?>
            <a href="index.php?page=<?php echo $page+1; ?>"><i class="fas fa-chevron-right"></i></a>
         <?php endif; ?>
      </div>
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
            <div class="socials" style="display:flex; gap:15px; color:#ccc;">
               <a href="<?php echo $settings['social_insta']; ?>" style="color:inherit;"><i class="fab fa-instagram"></i></a>
               <a href="<?php echo $settings['social_tiktok']; ?>" style="color:inherit;"><i class="fab fa-tiktok"></i></a>
               <a href="<?php echo $settings['social_fb']; ?>" style="color:inherit;"><i class="fab fa-facebook-f"></i></a>
               <a href="<?php echo $settings['social_pinterest']; ?>" style="color:inherit;"><i class="fab fa-pinterest"></i></a>
            </div>
         </div>
      </div>
      <div class="footer-bottom">
         <p>&copy; 2026 <?php echo $settings['logo_text']; ?> Store. All rights reserved.</p>
      </div>
   </footer>

   <script>
      const banners = [
         { 
            img: "<?php echo $settings['hero_banner']; ?>", 
            title: "<?php echo str_replace(',', ',<br>', $settings['hero_title']); ?>",
            subtitle: "<?php echo $settings['hero_subtitle']; ?>",
            desc: "<?php echo $settings['hero_desc']; ?>"
         },
         { 
            img: "<?php echo $settings['hero_banner_2']; ?>", 
            title: "<?php echo str_replace(',', ',<br>', $settings['hero_title_2']); ?>",
            subtitle: "<?php echo $settings['hero_subtitle_2']; ?>",
            desc: "<?php echo $settings['hero_desc_2']; ?>"
         },
         { 
            img: "<?php echo $settings['hero_banner_3']; ?>", 
            title: "<?php echo str_replace(',', ',<br>', $settings['hero_title_3']); ?>",
            subtitle: "<?php echo $settings['hero_subtitle_3']; ?>",
            desc: "<?php echo $settings['hero_desc_3']; ?>"
         }
      ];

      let currentIndex = 0;
      const heroSection = document.getElementById('hero-slider');
      const hTitle = document.getElementById('hero-title');
      const hSubtitle = document.getElementById('hero-subtitle');
      const hDesc = document.getElementById('hero-desc');

      function changeBanner() {
         currentIndex = (currentIndex + 1) % banners.length;
         const current = banners[currentIndex];
         
         // Apply updates
         if(heroSection) heroSection.style.backgroundImage = `url('${current.img}')`;
         if(hTitle) hTitle.innerHTML = current.title;
         if(hSubtitle) hSubtitle.innerText = current.subtitle;
         if(hDesc) hDesc.innerText = current.desc;
      }

      // Change every 1000ms (1 second)
      setInterval(changeBanner, 1000);
   </script>

</body>
</html>