<?php
include 'config.php';
session_start();

// সেশন থেকে ইউজার আইডি নেওয়া হচ্ছে। যদি লগইন না থাকে তবে লগইন পেজে পাঠাবে।
if(!isset($_SESSION['user_id'])){
   header('location:login.php');
   exit();
}
$user_id = $_SESSION['user_id'];

// কার্টে কয়টা প্রোডাক্ট আছে তা গণনা করা (হেডারের জন্য)
$cart_count_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
$cart_rows_number = mysqli_num_rows($cart_count_query);

// $message ভেরিয়েবলটি আগে থেকেই খালি অ্যারে হিসেবে ডিফাইন করা হলো যাতে এরর না আসে
$message = array(); 

if(isset($_POST['update_cart'])){
   $update_quantity = $_POST['cart_quantity'];
   $update_id = $_POST['cart_id'];
   mysqli_query($conn, "UPDATE `cart` SET quantity = '$update_quantity' WHERE id = '$update_id' AND user_id = '$user_id'");
   $message[] = 'Cart quantity updated!';
   header('location:cart.php');
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `cart` WHERE id = '$delete_id' AND user_id = '$user_id'");
   header('location:cart.php');
}

if(isset($_GET['delete_all'])){
   mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'");
   header('location:cart.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Shopping Cart | VELA Store</title>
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

      .cart-container { padding: 50px 8%; min-height: 70vh; }
      .title { font-size: 24px; text-transform: uppercase; letter-spacing: 2px; text-align: center; margin-bottom: 40px; color: var(--navy); }
      
      .cart-table { width: 100%; border-collapse: collapse; margin-top: 30px; background: #fff; }
      .cart-table th { background: var(--navy); color: #fff; padding: 15px; font-weight: 400; font-size: 14px; }
      .cart-table td { padding: 15px; border-bottom: 1px solid #eee; text-align: center; color: #333; }
      .cart-table img { height: 100px; object-fit: contain; }
      
      .qty-input { width: 60px; padding: 8px; text-align: center; border: 1px solid #ddd; }
      .update-btn { background: var(--teal); color: #fff; border: none; padding: 8px 15px; cursor: pointer; font-size: 12px; transition: 0.3s; }
      .update-btn:hover { background: var(--navy); }
      
      .cart-total { margin-top: 30px; text-align: right; border-top: 2px solid var(--navy); padding-top: 20px; }
      .cart-total p { font-size: 20px; font-weight: 600; color: var(--navy); margin-bottom: 10px; }
      .cart-total span { color: var(--teal); }
      
      .checkout-btn { display: inline-block; background: var(--navy); color: #fff; padding: 15px 40px; text-decoration: none; font-weight: 600; letter-spacing: 1px; transition: 0.3s; }
      .checkout-btn:hover { background: var(--teal); }
      .delete-btn { color: #e74c3c; text-decoration: none; font-size: 14px; }
      .delete-btn:hover { text-decoration: underline; }

      .cart-icon-container { position: relative; display: inline-block; }
      .cart-badge { position: absolute; top: -8px; right: -10px; background: var(--teal); color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; font-weight: bold; }

      .message { background: var(--teal); color: #fff; padding: 10px; text-align: center; margin-bottom: 20px; border-radius: 5px; }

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

   <div class="cart-container">
      <h2 class="title">Your Shopping Cart</h2>

      <?php
      // এখানে চেক করা হচ্ছে $message অ্যারেটি খালি কি না
      if(!empty($message)){
         foreach($message as $msg){
            echo '<div class="message">'.$msg.'</div>';
         }
      }
      ?>

      <table class="cart-table">
         <thead>
            <tr>
               <th>Image</th>
               <th>Name</th>
               <th>Price</th>
               <th>Quantity</th>
               <th>Total</th>
               <th>Action</th>
            </tr>
         </thead>
         <tbody>
            <?php
            $grand_total = 0;
            $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
            if(mysqli_num_rows($cart_query) > 0){
               while($fetch_cart = mysqli_fetch_assoc($cart_query)){
                  $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
                  $grand_total += $sub_total;
            ?>
            <tr>
               <td><img src="uploaded_img/<?php echo $fetch_cart['image']; ?>" alt=""></td>
               <td><?php echo $fetch_cart['name']; ?></td>
               <td>৳<?php echo $fetch_cart['price']; ?></td>
               <td>
                  <form action="" method="post">
                     <input type="hidden" name="cart_id" value="<?php echo $fetch_cart['id']; ?>">
                     <input type="number" name="cart_quantity" class="qty-input" min="1" value="<?php echo $fetch_cart['quantity']; ?>">
                     <input type="submit" name="update_cart" value="Update" class="update-btn">
                  </form>
               </td>
               <td>৳<?php echo $sub_total; ?></td>
               <td><a href="cart.php?delete=<?php echo $fetch_cart['id']; ?>" class="delete-btn" onclick="return confirm('Remove this item?');"><i class="fas fa-trash"></i></a></td>
            </tr>
            <?php
               }
            } else {
               echo '<tr><td colspan="6" style="padding:50px; color:#999;">Your cart is empty! <br><br> <a href="index.php" style="color:var(--teal);">Shop Now</a></td></tr>';
            }
            ?>
         </tbody>
      </table>

      <?php if($grand_total > 0): ?>
      <div class="cart-total">
         <p>Grand Total: <span>৳<?php echo $grand_total; ?></span></p>
         <a href="cart.php?delete_all" onclick="return confirm('Clear all items from cart?');" style="color:red; font-size:12px; text-decoration:none; margin-bottom:15px; display:inline-block;">CLEAR ALL CART</a><br>
         <a href="checkout.php" class="checkout-btn">PROCEED TO CHECKOUT</a>
      </div>
      <?php endif; ?>
   </div>

   <footer>
      <div class="footer-bottom">
         <p>&copy; 2026 VELA Store. All rights reserved.</p>
      </div>
   </footer>
</body>
</html>