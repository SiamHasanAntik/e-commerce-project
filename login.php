<?php
include 'config.php';
session_start();

if(isset($_POST['submit'])){
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));

   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND password = '$pass'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $row = mysqli_fetch_assoc($select_users);
      if($row['user_type'] == 'admin'){
         $_SESSION['admin_name'] = $row['name'];
         $_SESSION['admin_email'] = $row['email'];
         $_SESSION['admin_id'] = $row['id'];
         header('location:admin_page.php');
      }elseif($row['user_type'] == 'user'){
         $_SESSION['user_name'] = $row['name'];
         $_SESSION['user_email'] = $row['email'];
         $_SESSION['user_id'] = $row['id'];
         header('location:index.php');
      }
   }else{
      $message[] = 'Incorrect email or password!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login | VELA Store</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
      
      :root {
         --navy: #001f3f;
         --teal: #008080;
         --light-bg: #f4f7f8;
      }

      * {
         margin: 0;
         padding: 0;
         box-sizing: border-box;
         font-family: 'Poppins', sans-serif;
      }

      body {
         background: var(--light-bg);
      }

      .form-container {
         min-height: 100vh;
         display: flex;
         align-items: center;
         justify-content: center;
         padding: 20px;
      }

      form {
         width: 100%;
         max-width: 450px;
         background: #fff;
         padding: 40px;
         text-align: center;
         border-radius: 10px;
         box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      }

      form h3 {
         font-size: 28px;
         margin-bottom: 25px;
         color: var(--navy);
         letter-spacing: 3px;
         text-transform: uppercase;
         font-weight: 600;
      }

      .box {
         width: 100%;
         margin: 12px 0;
         padding: 15px;
         border: 1px solid #eee;
         background: #fdfdfd;
         border-radius: 5px;
         outline: none;
         font-size: 14px;
         transition: 0.3s;
      }

      .box:focus {
         border-color: var(--teal);
         box-shadow: 0 0 5px rgba(0, 128, 128, 0.1);
      }

      .form-btn {
         width: 100%;
         padding: 15px;
         background: var(--navy);
         color: #fff;
         border: none;
         cursor: pointer;
         font-weight: 600;
         letter-spacing: 1px;
         border-radius: 5px;
         transition: 0.3s;
         margin-top: 15px;
      }

      .form-btn:hover {
         background: var(--teal);
      }

      .message {
         background: #ff7675;
         color: #fff;
         padding: 12px;
         margin-bottom: 20px;
         border-radius: 5px;
         font-size: 14px;
         display: block;
      }

      form p {
         margin-top: 25px;
         font-size: 14px;
         color: #666;
      }

      form p a {
         color: var(--teal);
         text-decoration: none;
         font-weight: 600;
         transition: 0.3s;
      }

      form p a:hover {
         color: var(--navy);
         text-decoration: underline;
      }

      .logo-top {
         font-size: 40px;
         font-weight: 700;
         color: var(--navy);
         letter-spacing: 5px;
         margin-bottom: 10px;
         display: block;
         text-decoration: none;
      }
   </style>
</head>
<body>

<div class="form-container">
   <form action="" method="post">
      <a href="index.php" class="logo-top">VELA</a>
      <h3>Welcome Back</h3>

      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message">'.$msg.'</div>';
         }
      }
      ?>

      <input type="email" name="email" placeholder="Enter your email" required class="box">
      <input type="password" name="password" placeholder="Enter your password" required class="box">
      
      <input type="submit" name="submit" value="LOGIN NOW" class="form-btn">
      
      <p>Don't have an account? <a href="register.php">Register Now</a></p>
      <p style="margin-top: 10px;"><a href="index.php" style="color:#999; font-weight: 400; font-size: 13px;">← Back to Home</a></p>
   </form>
</div>

</body>
</html>