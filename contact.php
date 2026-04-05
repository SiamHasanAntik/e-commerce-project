<?php include 'config.php'; session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Contact Us | VELA</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <section style="padding: 100px 8%;">
      <h2 class="title">Send Us a Message</h2>
      <form action="" style="max-width: 600px; margin: 0 auto; display: flex; flex-direction: column; gap: 15px;">
         <input type="text" placeholder="Your Name" style="padding:15px; border:1px solid #ddd;">
         <input type="email" placeholder="Your Email" style="padding:15px; border:1px solid #ddd;">
         <textarea placeholder="Your Message" style="padding:15px; border:1px solid #ddd; height: 150px;"></textarea>
         <button type="submit" class="add-btn">Send Message</button>
      </form>
   </section>
</body>
</html>