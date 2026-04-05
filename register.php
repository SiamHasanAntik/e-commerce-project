<?php
include 'config.php';

if(isset($_POST['submit'])){
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = mysqli_real_escape_string($conn, md5($_POST['password']));
   $cpass = mysqli_real_escape_string($conn, md5($_POST['cpassword']));

   $select_users = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email'") or die('query failed');

   if(mysqli_num_rows($select_users) > 0){
      $message[] = 'user already exist!';
   }else{
      if($pass != $cpass){
         $message[] = 'confirm password not matched!';
      }else{
         mysqli_query($conn, "INSERT INTO `users`(name, email, password) VALUES('$name', '$email', '$cpass')") or die('query failed');
         header('location:login.php');
      }
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Register | VELA</title>
   <link rel="stylesheet" href="style.css">
   <style>
      .form-container{ min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--light-bg); padding:20px; }
      .form-container form{ width: 450px; border-radius: 5px; background: #fff; padding: 40px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
      .form-container form h3{ font-size: 30px; margin-bottom: 25px; color: var(--navy); text-transform: uppercase; letter-spacing: 2px; }
      .box{ width: 100%; margin: 12px 0; padding: 15px; border: 1px solid #ddd; outline: none; border-radius: 3px; }
      .form-btn{ width: 100%; padding: 15px; background: var(--navy); color: #fff; cursor: pointer; border: none; font-size: 16px; letter-spacing: 1px; margin-top: 10px; }
      .form-container p{ margin-top: 20px; font-size: 14px; }
      .form-container a{ color: var(--teal); text-decoration: none; font-weight: 600; }
   </style>
</head>
<body>

<div class="form-container">
   <form action="" method="post">
      <h3>Create Account</h3>
      <input type="text" name="name" placeholder="enter your name" required class="box">
      <input type="email" name="email" placeholder="enter your email" required class="box">
      <input type="password" name="password" placeholder="enter your password" required class="box">
      <input type="password" name="cpassword" placeholder="confirm your password" required class="box">
      <input type="submit" name="submit" value="REGISTER NOW" class="form-btn">
      <p>already have an account? <a href="login.php">login now</a></p>
   </form>
</div>

</body>
</html>