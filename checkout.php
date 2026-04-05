<?php
include 'config.php';
session_start();

// সেশন থেকে আইডি নেওয়া হচ্ছে যাতে প্রোফাইলে অর্ডার দেখা যায়
$user_id = $_SESSION['user_id']; 

if(!isset($user_id)){
   header('location:login.php');
   exit();
}

if(isset($_POST['order_btn'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $number = $_POST['number'];
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $method = mysqli_real_escape_string($conn, $_POST['method']);
   $address = mysqli_real_escape_string($conn, 'flat no. '. $_POST['flat'].', '. $_POST['street'].', '. $_POST['city'].', '. $_POST['country'].' - '. $_POST['pin_code']);
   $placed_on = date('d-M-Y');

   $cart_total = 0;
   $cart_products = array(); // খালি অ্যারে হিসেবে ডিক্লেয়ার করা হয়েছে

   $cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
   if(mysqli_num_rows($cart_query) > 0){
      while($cart_item = mysqli_fetch_assoc($cart_query)){
         $cart_products[] = $cart_item['name'].' ('.$cart_item['quantity'].') ';
         $sub_total = ($cart_item['price'] * $cart_item['quantity']);
         $cart_total += $sub_total;
      }
   }

   $total_products = implode(', ', $cart_products);

   $order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND number = '$number' AND email = '$email' AND method = '$method' AND address = '$address' AND total_products = '$total_products' AND total_price = '$cart_total' AND user_id = '$user_id'");

   if($cart_total == 0){
      $message[] = 'Your cart is empty';
   }else{
      if(mysqli_num_rows($order_query) > 0){
         $message[] = 'Order already placed!';
      }else{
         // এখানে $user_id সেশন থেকে আসা আইডি ডাটাবেজে পাঠাচ্ছে
         mysqli_query($conn, "INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on) VALUES('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products', '$cart_total', '$placed_on')");
         mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'");
         $message[] = 'Order placed successfully!';
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Checkout | VELA Store</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      :root { --navy: #001f3f; --teal: #008080; --light-bg: #f4f7f8; }
      * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
      body { background-color: var(--light-bg); }

      header { background: #fff; border-bottom: 1px solid #eee; padding: 20px 8%; display: flex; justify-content: space-between; align-items: center; }
      .logo h1 { letter-spacing: 4px; color: var(--navy); font-weight: 600; text-decoration: none;}

      .display-order { text-align: center; padding: 30px 8%; background: white; margin: 30px 8%; border-radius: 8px; box-shadow: 0 5px 10px rgba(0,0,0,0.05); }
      .display-order p { line-height: 2; color: #666; font-size: 16px; }
      .display-order p span { color: var(--teal); font-weight: 600; }
      .grand-total { margin-top: 15px; font-size: 20px; color: var(--navy); font-weight: 600; }

      .checkout-form { padding: 20px 8%; }
      .checkout-form form { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 5px 10px rgba(0,0,0,0.05); }
      .checkout-form h3 { margin-bottom: 25px; color: var(--navy); text-transform: uppercase; letter-spacing: 2px; text-align: center; }
      
      .flex { display: flex; flex-wrap: wrap; gap: 20px; }
      .inputBox { flex: 1 1 400px; margin-bottom: 15px; }
      .inputBox span { display: block; margin-bottom: 10px; color: #666; font-size: 14px; }
      .inputBox input, .inputBox select { width: 100%; padding: 12px; background: var(--light-bg); border: 1px solid #ddd; border-radius: 4px; outline: none; }
      
      .btn-order { width: 100%; padding: 15px; background: var(--navy); color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; font-size: 16px; transition: 0.3s; margin-top: 20px; }
      .btn-order:hover { background: var(--teal); }
      
      .message { background: var(--teal); color: white; padding: 15px; text-align: center; margin: 20px 8%; border-radius: 5px; }
   </style>
</head>
<body>

<header>
   <div class="logo"><a href="index.php" style="text-decoration:none;"><h1>VELA</h1></a></div>
   <a href="cart.php" style="color:var(--navy); text-decoration:none;"><i class="fas fa-arrow-left"></i> Back to Cart</a>
</header>

<?php
if(isset($message)){
   foreach($message as $msg){
      echo '<div class="message">'.$msg.'</div>';
   }
}
?>

<section class="display-order">
   <?php  
      $grand_total = 0;
      $select_cart = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
      if(mysqli_num_rows($select_cart) > 0){
         while($fetch_cart = mysqli_fetch_assoc($select_cart)){
            $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
            $grand_total += $total_price;
   ?>
   <p> <?php echo $fetch_cart['name']; ?> <span>(<?php echo '৳'.$fetch_cart['price'].' x '. $fetch_cart['quantity']; ?>)</span> </p>
   <?php
         }
      }else{
         echo '<p class="empty">your cart is empty</p>';
      }
   ?>
   <div class="grand-total"> Grand Total: <span>৳<?php echo $grand_total; ?></span> </div>
</section>

<section class="checkout-form">
   <form action="" method="post">
      <h3>Place Your Order</h3>
      <div class="flex">
         <div class="inputBox">
            <span>Your Name :</span>
            <input type="text" name="name" required placeholder="Enter your name">
         </div>
         <div class="inputBox">
            <span>Your Number :</span>
            <input type="number" name="number" required placeholder="Enter your number">
         </div>
         <div class="inputBox">
            <span>Your Email :</span>
            <input type="email" name="email" required placeholder="Enter your email">
         </div>
         <div class="inputBox">
            <span>Payment Method :</span>
            <select name="method">
               <option value="cash on delivery">Cash on Delivery</option>
               <option value="bkash">bKash</option>
               <option value="nagad">Nagad</option>
            </select>
         </div>
         <div class="inputBox">
            <span>Address Line 01 (Flat/House No) :</span>
            <input type="text" name="flat" required placeholder="e.g. flat no.">
         </div>
         <div class="inputBox">
            <span>Address Line 02 (Street Name) :</span>
            <input type="text" name="street" required placeholder="e.g. street name">
         </div>
         <div class="inputBox">
            <span>City :</span>
            <input type="text" name="city" required placeholder="e.g. Dhaka">
         </div>
         <div class="inputBox">
            <span>Country :</span>
            <input type="text" name="country" required placeholder="e.g. Bangladesh">
         </div>
         <div class="inputBox">
            <span>Pin Code :</span>
            <input type="number" name="pin_code" required placeholder="e.g. 1234">
         </div>
      </div>
      <input type="submit" value="Order Now" class="btn-order" name="order_btn">
   </form>
</section>

</body>
</html>