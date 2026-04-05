<?php
include 'config.php';
session_start();

// ইউজার লগইন করা না থাকলে লগইন পেজে পাঠিয়ে দেবে
if(!isset($_SESSION['user_id'])){
   header('location:login.php');
   exit();
}

$user_id = $_SESSION['user_id'];

// হেডারে কার্ট সংখ্যা দেখানোর জন্য
$cart_count_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
$cart_rows_number = mysqli_num_rows($cart_count_query);

// ইউজারের তথ্য ডাটাবেজ থেকে আনা
$user_query = mysqli_query($conn, "SELECT * FROM `users` WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Profile | VELA Store</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
      :root { --navy: #001f3f; --teal: #008080; --light-bg: #f4f7f8; }
      * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
      body { background-color: var(--light-bg); }

      /* Full Header Styles */
      header { position: sticky; top: 0; z-index: 1000; background: #fff; border-bottom: 1px solid #eee; }
      .top-navy-bar { height: 30px; background: var(--navy); width: 100%; }
      .header-top { padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; }
      .logo h1 { letter-spacing: 4px; color: var(--navy); font-weight: 600; text-decoration: none; }
      .user-icons i { margin-left: 15px; cursor: pointer; color: #333; }
      nav { padding-bottom: 15px; display: flex; justify-content: center; gap: 20px; font-size: 13px; text-transform: uppercase; }
      nav a { text-decoration: none; color: #333; font-weight: 500; }
      .cart-badge { background: var(--teal); color: white; font-size: 10px; padding: 2px 5px; border-radius: 50%; position: absolute; top: -8px; right: -10px; }

      /* Profile Section */
      .profile-container { padding: 50px 8%; min-height: 80vh; }
      .user-info-card { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 40px; border-left: 5px solid var(--navy); }
      .user-info-card h2 { color: var(--navy); margin-bottom: 10px; text-transform: capitalize; }
      .user-info-card p { color: #666; font-size: 14px; }
      .logout-link { display: inline-block; margin-top: 15px; color: #e74c3c; text-decoration: none; font-weight: 600; font-size: 14px; }

      /* Order Table */
      .orders-section h3 { margin-bottom: 20px; color: var(--navy); text-transform: uppercase; letter-spacing: 1px; }
      .order-table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
      .order-table th { background: var(--navy); color: #fff; padding: 15px; text-align: left; font-weight: 400; font-size: 14px; }
      .order-table td { padding: 15px; border-bottom: 1px solid #eee; font-size: 13px; color: #333; line-height: 1.6; }
      
      .status { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; text-transform: uppercase; }
      .pending { background: #fff3cd; color: #856404; }
      .completed { background: #d4edda; color: #155724; }

      /* Footer */
      footer { background: var(--navy); color: #fff; padding: 60px 8% 20px; margin-top: 50px; }
      .footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px; }
      .footer-box h3 { font-size: 14px; margin-bottom: 20px; }
      .footer-box a { color: #ccc; text-decoration: none; font-size: 14px; display: block; margin-bottom: 10px; }
      .footer-bottom { text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #1a3a5a; font-size: 12px; }
   </style>
</head>
<body>

   <header>
      <div class="top-navy-bar"></div>
      <div class="header-top">
         <div class="search"><i class="fas fa-search"></i> Search</div>
         <div class="logo"><a href="index.php" style="text-decoration:none; color:inherit;"><h1>VELA</h1></a></div>
         <div class="user-icons">
            <a href="profile.php"><i class="fas fa-user"></i></a>
            <a href="cart.php" style="position:relative;"><i class="fas fa-shopping-bag"></i><span class="cart-badge"><?php echo $cart_rows_number; ?></span></a>
         </div>
      </div>
      <nav>
         <a href="index.php">Home</a>
         <a href="shop_all.php">Shop All</a>
         <a href="new_arrivals.php">New Arrivals</a>
         <a href="about.php">About</a>
         <a href="contact.php">Contact</a>
      </nav>
   </header>

   <div class="profile-container">
      <div class="user-info-card">
         <h2>Welcome, <?php echo $user_data['name']; ?>!</h2>
         <p><strong>Email:</strong> <?php echo $user_data['email']; ?></p>
         <p><strong>Account Type:</strong> <?php echo $user_data['user_type']; ?></p>
         <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout from account</a>
      </div>

      <div class="orders-section">
         <h3>My Order History</h3>
         <table class="order-table">
            <thead>
               <tr>
                  <th>Date</th>
                  <th>Order Items</th>
                  <th>Total Price</th>
                  <th>Payment Method</th>
                  <th>Status</th>
               </tr>
            </thead>
            <tbody>
               <?php
               $select_orders = mysqli_query($conn, "SELECT * FROM `orders` WHERE user_id = '$user_id' ORDER BY id DESC");
               if(mysqli_num_rows($select_orders) > 0){
                  while($fetch_orders = mysqli_fetch_assoc($select_orders)){
               ?>
               <tr>
                  <td><?php echo $fetch_orders['placed_on']; ?></td>
                  <td><?php echo $fetch_orders['total_products']; ?></td>
                  <td><b>৳<?php echo $fetch_orders['total_price']; ?></b></td>
                  <td><?php echo strtoupper($fetch_orders['method']); ?></td>
                  <td>
                     <span class="status <?php echo ($fetch_orders['payment_status'] == 'pending') ? 'pending' : 'completed'; ?>">
                        <?php echo $fetch_orders['payment_status']; ?>
                     </span>
                  </td>
               </tr>
               <?php
                  }
               } else {
                  echo '<tr><td colspan="5" style="text-align:center; padding:40px; color:#999;">You haven\'t placed any orders yet.</td></tr>';
               }
               ?>
            </tbody>
         </table>
      </div>
   </div>

   <footer>
      <div class="footer-container">
         <div class="footer-box">
            <h3>CUSTOMER SERVICE</h3>
            <a href="#">FAQ</a>
            <a href="#">Shipping & Returns</a>
            <a href="#">Contact Us</a>
         </div>
         <div class="footer-box">
            <h3>QUICK LINKS</h3>
            <a href="index.php">Home</a>
            <a href="profile.php">My Account</a>
            <a href="cart.php">Cart</a>
         </div>
         <div class="footer-box">
            <h3>NEWSLETTER</h3>
            <p style="font-size:12px; color:#ccc; margin-bottom:15px;">Subscribe to get latest updates.</p>
            <div style="display:flex; border-bottom:1px solid #444;">
               <input type="text" placeholder="Your Email" style="background:none; border:none; color:#fff; padding:10px; width:100%;">
               <button style="background:var(--teal); border:none; color:#fff; padding:10px;"><i class="fas fa-paper-plane"></i></button>
            </div>
         </div>
      </div>
      <div class="footer-bottom">
         <p>&copy; 2026 VELA Store. All rights reserved.</p>
      </div>
   </footer>

</body>
</html>