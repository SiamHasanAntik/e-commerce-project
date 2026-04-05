<?php 
include 'config.php'; 
session_start(); 

// কার্ট কাউন্ট জানার জন্য (যদি হেডারে দেখাতে চান)
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$cart_rows_number = 0;
if($user_id != ''){
   $cart_count_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
   $cart_rows_number = mysqli_num_rows($cart_count_query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shop All | VELA Store</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      /* VELA Theme Styles */
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
      :root { --navy: #001f3f; --teal: #008080; --light-bg: #f4f7f8; }
      * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

      body { background-color: #fff; }

      /* Header Style (Same as your other pages) */
      header { position: sticky; top: 0; z-index: 1000; background: #fff; border-bottom: 1px solid #eee; }
      .top-navy-bar { height: 30px; background: var(--navy); width: 100%; }
      .header-top { padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
      .logo h1 { letter-spacing: 4px; color: var(--navy); font-weight: 600; text-decoration: none; }
      nav { padding-bottom: 15px; display: flex; justify-content: center; gap: 20px; font-size: 13px; text-transform: uppercase; }
      nav a { text-decoration: none; color: #333; font-weight: 500; }

      /* Product Section */
      .product-section { padding: 50px 8%; }
      .title { font-size: 28px; text-align: center; margin-bottom: 40px; color: var(--navy); text-transform: uppercase; letter-spacing: 2px; }

      .products-grid { 
         display: grid; 
         grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
         gap: 30px; 
      }

      .p-card { 
         background: #fff; 
         padding: 15px; 
         text-align: center; 
         transition: 0.3s; 
         border: 1px solid #f1f1f1;
         position: relative;
      }
      .p-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

      .p-card img { 
         width: 100%; 
         height: 300px; 
         object-fit: contain; 
         cursor: pointer;
         background: #f9f9f9;
         margin-bottom: 15px;
      }

      .p-card h3 { 
         font-size: 16px; 
         color: #333; 
         margin-bottom: 10px; 
         font-weight: 400; 
         cursor: pointer;
      }
      .p-card h3:hover { color: var(--teal); }

      .p-card .price { 
         font-weight: 600; 
         color: var(--navy); 
         margin-bottom: 15px; 
         font-size: 18px;
      }

      .add-btn { 
         width: 100%; 
         padding: 12px; 
         background: var(--navy); 
         color: #fff; 
         border: none; 
         cursor: pointer; 
         font-size: 13px; 
         letter-spacing: 1px;
         transition: 0.3s;
      }
      .add-btn:hover { background: var(--teal); }

      /* Cart Badge Style */
      .cart-icon-container { position: relative; }
      .cart-badge { position: absolute; top: -8px; right: -10px; background: var(--teal); color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; }

   </style>
</head>
<body>

   <header>
      <div class="top-navy-bar"></div>
      <div class="header-top">
         <div class="search"><i class="fas fa-search"></i> Search</div>
         <div class="logo"><a href="index.php" style="text-decoration:none;"><h1>VELA</h1></a></div>
         <div class="user-icons" style="display:flex; gap:15px;">
            <a href="profile.php" style="color:inherit;"><i class="far fa-user"></i></a>
            <a href="cart.php" class="cart-icon-container" style="color:inherit;">
               <i class="fas fa-shopping-bag"></i>
               <span class="cart-badge"><?php echo $cart_rows_number; ?></span>
            </a>
         </div>
      </div>
      <nav>
         <a href="shop_all.php" style="color:var(--teal); font-weight:bold;">Shop All</a>
         <a href="new_arrivals.php">New Arrivals</a>
         <a href="sale.php">Sale</a>
         <a href="brands.php">Brands</a>
         <a href="about.php">About</a>
      </nav>
   </header>

   <section class="product-section">
      <h2 class="title">Our Entire Collection</h2>
      <div class="products-grid">
         <?php
            $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
            if(mysqli_num_rows($select_products) > 0){
               while($fetch_products = mysqli_fetch_assoc($select_products)){
         ?>
         <div class="p-card">
            <a href="view_details.php?id=<?php echo $fetch_products['id']; ?>" style="text-decoration:none; color:inherit;">
               <img src="uploaded_img/<?php echo $fetch_products['image']; ?>" alt="">
               <h3><?php echo $fetch_products['name']; ?></h3>
            </a>
            <p class="price">৳<?php echo $fetch_products['price']; ?></p>
            
            <form action="index.php" method="post">
               <input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
               <input type="hidden" name="product_price" value="<?php echo $fetch_products['price']; ?>">
               <input type="hidden" name="product_image" value="<?php echo $fetch_products['image']; ?>">
               <input type="hidden" name="product_quantity" value="1">
               <button type="submit" name="add_to_cart" class="add-btn">ADD TO CART</button>
            </form>
         </div>
         <?php 
               }
            } else {
               echo '<p style="text-align:center; width:100%;">No products found!</p>';
            }
         ?>
      </div>
   </section>

</body>
</html>