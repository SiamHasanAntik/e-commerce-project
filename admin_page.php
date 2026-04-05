<?php
include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
   exit();
}

// অ্যাডমিন প্রোফাইল তথ্য আনা
$admin_profile_query = mysqli_query($conn, "SELECT * FROM `users` WHERE id = '$admin_id'") or die('query failed');
$admin_data = mysqli_fetch_assoc($admin_profile_query);

// সাইট সেটিংস আপডেট লজিক
if(isset($_POST['update_site_settings'])){
    foreach($_POST['settings'] as $key => $value){
        $val = mysqli_real_escape_string($conn, $value);
        mysqli_query($conn, "UPDATE `site_settings` SET setting_value = '$val' WHERE setting_key = '$key'");
    }
    
    // ব্যানার ইমেজ আপলোড হ্যান্ডেলিং (ব্যানার ১, ২, ৩)
    $banners = ['hero_banner', 'hero_banner_2', 'hero_banner_3'];
    foreach($banners as $banner_key){
        if(!empty($_FILES[$banner_key]['name'])){
            $image_name = $_FILES[$banner_key]['name'];
            $tmp_name = $_FILES[$banner_key]['tmp_name'];
            $folder = 'images/'.$image_name;
            if(move_uploaded_file($tmp_name, $folder)){
                mysqli_query($conn, "UPDATE `site_settings` SET setting_value = '$folder' WHERE setting_key = '$banner_key'");
            }
        }
    }
    $message[] = 'Site settings updated successfully!';
}

// প্রোডাক্ট অ্যাড করার লজিক
if(isset($_POST['add_product'])){
   $p_name = mysqli_real_escape_string($conn, $_POST['p_name']);
   $p_price = $_POST['p_price'];
   $p_cat = $_POST['p_cat']; 
   $p_details = mysqli_real_escape_string($conn, $_POST['p_details']); 
   $p_image = $_FILES['p_image']['name'];
   $p_image_tmp_name = $_FILES['p_image']['tmp_name'];
   $p_image_folder = 'uploaded_img/'.$p_image;

   $insert = mysqli_query($conn, "INSERT INTO `products`(name, price, image, category, details) VALUES('$p_name', '$p_price', '$p_image', '$p_cat', '$p_details')");
   if($insert){
      move_uploaded_file($p_image_tmp_name, $p_image_folder);
      $message[] = 'Product added successfully!';
   }else{
      $message[] = 'Could not add the product';
   }
}

// প্রোডাক্ট ডিলিট লজিক
if(isset($_GET['delete'])){
   $id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `products` WHERE id = $id");
   header('location:admin_page.php');
}

// অর্ডার আপডেট এবং ডিলিট লজিক
if(isset($_POST['update_order'])){
   $order_id = $_POST['order_id'];
   $update_payment = $_POST['update_payment'];
   mysqli_query($conn, "UPDATE `orders` SET payment_status = '$update_payment' WHERE id = '$order_id'");
   $message[] = 'Payment status has been updated!';
}

if(isset($_GET['delete_order'])){
   $delete_id = $_GET['delete_order'];
   mysqli_query($conn, "DELETE FROM `orders` WHERE id = '$delete_id'");
   header('location:admin_page.php#orders-section');
}

// সেটিংস ডাটা তুলে আনা
$settings = [];
$s_query = mysqli_query($conn, "SELECT * FROM `site_settings`") or die('Query failed');
while($row = mysqli_fetch_assoc($s_query)){
    $settings[$row['setting_key']] = $row['setting_value'];
}

// গ্রাফ চার্টের জন্য ডাটা (গত ৭ দিন)
$chart_labels = [];
$chart_data = [];
for($i=6; $i>=0; $i--){
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('D', strtotime($date));
    $order_res = mysqli_query($conn, "SELECT * FROM `orders` WHERE placed_on LIKE '%$date%'");
    $chart_data[] = mysqli_num_rows($order_res);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard | <?php echo $settings['logo_text']; ?></title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   <style>
      @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');
      
      :root { 
          --primary: #6c5ce7; 
          --secondary: #a29bfe;
          --dark: #2d3436; 
          --light: #f9f9fb;
          --white: #ffffff;
          --danger: #ff7675;
          --success: #55efc4;
      }

      * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
      body { background: var(--light); color: var(--dark); display: flex; }

      /* Sidebar Navigation */
      .sidebar { width: 260px; background: var(--white); height: 100vh; position: fixed; border-right: 1px solid #eee; padding: 25px; overflow-y: auto; }
      .sidebar .logo { font-size: 24px; font-weight: 800; color: var(--primary); margin-bottom: 40px; display: flex; align-items: center; gap: 10px; }
      .sidebar .logo span { color: var(--dark); }
      .nav-links { list-style: none; }
      .nav-links li { margin-bottom: 10px; }
      .nav-links a { text-decoration: none; color: #636e72; padding: 12px 15px; display: flex; align-items: center; gap: 12px; border-radius: 10px; transition: 0.3s; font-weight: 500; }
      .nav-links a:hover, .nav-links a.active { background: var(--primary); color: var(--white); }

      /* Main Content Area */
      .main-content { margin-left: 260px; width: calc(100% - 260px); padding: 30px; }
      
      .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
      .user-info { display: flex; align-items: center; gap: 10px; font-weight: 600; }

      /* Stats Cards */
      .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
      .stat-card { background: var(--white); padding: 20px; border-radius: 16px; border: 1px solid #eee; display: flex; align-items: center; gap: 15px; }
      .stat-card .icon { height: 45px; width: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
      .stat-card.blue .icon { background: #e0e7ff; color: #4f46e5; }
      .stat-card.green .icon { background: #dcfce7; color: #16a34a; }
      .stat-card.purple .icon { background: #f3e8ff; color: #9333ea; }
      .stat-card.orange .icon { background: #ffedd5; color: #ea580c; }
      .stat-card h4 { font-size: 20px; margin-top: 5px; }
      .stat-card p { font-size: 11px; color: #636e72; font-weight: 700; text-transform: uppercase; }

      /* Profile Card */
      .profile-card { background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; padding: 20px; border-radius: 16px; margin-bottom: 30px; display: flex; align-items: center; gap: 20px; }
      .profile-card img { height: 60px; width: 60px; border-radius: 50%; border: 3px solid rgba(255,255,255,0.3); }

      /* Sections & Forms */
      .dashboard-section { background: var(--white); border-radius: 16px; padding: 25px; border: 1px solid #eee; margin-bottom: 30px; }
      .section-title { font-size: 18px; font-weight: 700; margin-bottom: 20px; color: var(--dark); display: flex; align-items: center; gap: 10px; }
      
      .grid-forms { display: grid; grid-template-columns: 1fr 1fr; gap: 25px; }
      @media (max-width: 1100px) { .grid-forms { grid-template-columns: 1fr; } }

      .input-group { margin-bottom: 15px; }
      .input-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #636e72; }
      input, select, textarea { width: 100%; padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 10px; outline: none; transition: 0.3s; font-size: 14px; }
      input:focus { border-color: var(--primary); }

      .btn-primary { background: var(--primary); color: #fff; border: none; padding: 12px 25px; border-radius: 10px; cursor: pointer; font-weight: 600; width: 100%; margin-top: 10px; transition: 0.3s; }
      .btn-primary:hover { background: var(--dark); }
      
      /* Modern Table */
      .table-wrapper { overflow-x: auto; }
      table { width: 100%; border-collapse: collapse; margin-top: 10px; }
      th { text-align: left; padding: 15px; background: #f8fafc; font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
      td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
      .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }

      .msg-alert { background: var(--success); color: white; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; }
   </style>
</head>
<body>

   <aside class="sidebar">
      <div class="logo"><i class="fas fa-shopping-bag"></i> <span>VELA</span></div>
      <ul class="nav-links">
          <li><a href="admin_page.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
          <li><a href="#inventory-section"><i class="fas fa-box"></i> Products</a></li>
          <li><a href="#orders-section"><i class="fas fa-shopping-cart"></i> Orders</a></li>
          <li><a href="#settings-section"><i class="fas fa-cog"></i> Site Settings</a></li>
          <li><a href="#hero-edit-section"><i class="fas fa-image"></i> Banner Slider</a></li>
          <li><a href="index.php" target="_blank"><i class="fas fa-external-link-alt"></i> Visit Site</a></li>
          <li style="margin-top: 30px;"><a href="logout.php" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
   </aside>

   <main class="main-content">
      
      <div class="top-bar">
         <h2>Admin Dashboard</h2>
         <div class="user-info">
            <i class="far fa-bell" style="cursor:pointer; margin-right:15px;"></i>
            <img src="images/admin_avatar.png" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo $admin_data['name']; ?>&background=6c5ce7&color=fff'" style="height: 35px; border-radius: 50%;">
            <span><?php echo $admin_data['name']; ?></span>
         </div>
      </div>

      <?php if(isset($message)){ foreach($message as $msg){ echo '<div class="msg-alert">'.$msg.'</div>'; } } ?>

      <section class="profile-card">
          <img src="images/admin_avatar.png" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo $admin_data['name']; ?>&background=fff&color=6c5ce7'">
          <div>
              <h3>Welcome Back, <?php echo $admin_data['name']; ?>!</h3>
              <p style="font-size: 13px; opacity: 0.9;"><?php echo $admin_data['email']; ?> | System Administrator</p>
          </div>
      </section>

      <section class="stats-grid">
         <div class="stat-card blue">
            <div class="icon"><i class="fas fa-box"></i></div>
            <div>
               <p>Total Products</p>
               <?php $num_p = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `products`")); ?>
               <h4><?php echo $num_p; ?></h4>
            </div>
         </div>
         <div class="stat-card orange">
            <div class="icon"><i class="fas fa-clock"></i></div>
            <div>
               <p>New Orders</p>
               <?php $num_new_o = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `orders` WHERE payment_status = 'pending'")); ?>
               <h4><?php echo $num_new_o; ?></h4>
            </div>
         </div>
         <div class="stat-card green">
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <div>
               <p>Completed</p>
               <?php $num_done_o = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `orders` WHERE payment_status = 'completed'")); ?>
               <h4><?php echo $num_done_o; ?></h4>
            </div>
         </div>
         <div class="stat-card purple">
            <div class="icon"><i class="fas fa-users"></i></div>
            <div>
               <p>Customers</p>
               <?php $num_u = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `users` WHERE user_type='user'")); ?>
               <h4><?php echo $num_u; ?></h4>
            </div>
         </div>
      </section>

      <section class="dashboard-section">
          <div class="section-title"><i class="fas fa-chart-line"></i> Daily Orders (Last 7 Days)</div>
          <canvas id="orderChart" style="width:100%; max-height:250px;"></canvas>
      </section>

      <div class="grid-forms">
         <section class="dashboard-section">
            <div class="section-title"><i class="fas fa-plus-circle"></i> Upload Product</div>
            <form action="" method="post" enctype="multipart/form-data">
               <div class="input-group">
                  <label>Product Name</label>
                  <input type="text" name="p_name" placeholder="Ex: Premium Silk Panjabi" required>
               </div>
               <div style="display: flex; gap: 15px;">
                  <div class="input-group" style="flex: 1;">
                     <label>Price (৳)</label>
                     <input type="number" name="p_price" placeholder="1200" required>
                  </div>
                  <div class="input-group" style="flex: 1;">
                     <label>Category</label>
                     <select name="p_cat" required>
                        <option value="featured">Featured</option>
                        <option value="New Arrival">New Arrival</option>
                        <option value="Panjabi">Panjabi</option>
                        <option value="3-Piece">3-Piece</option>
                        <option value="Lifestyle">Lifestyle</option>
                        <option value="Accessories">Accessories</option>
                     </select>
                  </div>
               </div>
               <div class="input-group">
                  <label>Description</label>
                  <textarea name="p_details" placeholder="Write something about the product..." required></textarea>
               </div>
               <div class="input-group">
                  <label>Product Image</label>
                  <input type="file" name="p_image" accept="image/*" required>
               </div>
               <button type="submit" name="add_product" class="btn-primary">Upload Product</button>
            </form>
         </section>

         <section class="dashboard-section" id="settings-section">
            <div class="section-title"><i class="fas fa-tools"></i> Appearance & Nav Settings</div>
            <form action="" method="post" enctype="multipart/form-data">
               <div class="input-group">
                  <label>Logo Text</label>
                  <input type="text" name="settings[logo_text]" value="<?php echo $settings['logo_text']; ?>">
               </div>
               
               <p style="font-size: 11px; font-weight: 700; margin: 10px 0; color: var(--primary); text-transform:uppercase;">Navigation Menu Labels</p>
               <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                  <input type="text" name="settings[nav_1]" value="<?php echo $settings['nav_1']; ?>">
                  <input type="text" name="settings[nav_2]" value="<?php echo $settings['nav_2']; ?>">
                  <input type="text" name="settings[nav_3]" value="<?php echo $settings['nav_3']; ?>">
                  <input type="text" name="settings[nav_4]" value="<?php echo $settings['nav_4']; ?>">
               </div>

               <p style="font-size: 11px; font-weight: 700; margin: 15px 0 10px; color: var(--primary); text-transform:uppercase;">Section Headings (Titles)</p>
               <div class="input-group">
                  <label>New Arrivals Title</label>
                  <input type="text" name="settings[title_new_arrivals]" value="<?php echo $settings['title_new_arrivals']; ?>">
               </div>
               <div class="input-group">
                  <label>Categories Title</label>
                  <input type="text" name="settings[title_categories]" value="<?php echo $settings['title_categories']; ?>">
               </div>

               <p style="font-size: 11px; font-weight: 700; margin: 15px 0 10px; color: var(--primary); text-transform:uppercase;">Social Media Links</p>
               <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                  <input type="text" name="settings[social_fb]" value="<?php echo $settings['social_fb']; ?>" placeholder="Facebook URL">
                  <input type="text" name="settings[social_insta]" value="<?php echo $settings['social_insta']; ?>" placeholder="Instagram URL">
                  <input type="text" name="settings[social_tiktok]" value="<?php echo $settings['social_tiktok']; ?>" placeholder="TikTok URL">
                  <input type="text" name="settings[social_pinterest]" value="<?php echo $settings['social_pinterest']; ?>" placeholder="Pinterest URL">
               </div>
               
               <button type="submit" name="update_site_settings" class="btn-primary" style="background: var(--dark);">Save All Changes</button>
            </form>
         </section>
      </div>

      <section class="dashboard-section" id="hero-edit-section">
          <div class="section-title"><i class="fas fa-images"></i> Hero Banner Slider Settings (1s Interval)</div>
          <form action="" method="post" enctype="multipart/form-data">
              <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                  <div style="background: #f8fafc; padding: 15px; border-radius: 10px;">
                      <p style="font-weight:700; margin-bottom:10px;">Banner 1</p>
                      <input type="file" name="hero_banner" style="margin-bottom:10px;">
                      <input type="text" name="settings[hero_subtitle]" value="<?php echo $settings['hero_subtitle']; ?>" placeholder="Subtitle" style="margin-bottom:5px;">
                      <input type="text" name="settings[hero_title]" value="<?php echo $settings['hero_title']; ?>" placeholder="Main Title">
                  </div>
                  <div style="background: #f8fafc; padding: 15px; border-radius: 10px;">
                      <p style="font-weight:700; margin-bottom:10px;">Banner 2</p>
                      <input type="file" name="hero_banner_2" style="margin-bottom:10px;">
                      <input type="text" name="settings[hero_subtitle_2]" value="<?php echo $settings['hero_subtitle_2']; ?>" placeholder="Subtitle" style="margin-bottom:5px;">
                      <input type="text" name="settings[hero_title_2]" value="<?php echo $settings['hero_title_2']; ?>" placeholder="Main Title">
                  </div>
                  <div style="background: #f8fafc; padding: 15px; border-radius: 10px;">
                      <p style="font-weight:700; margin-bottom:10px;">Banner 3</p>
                      <input type="file" name="hero_banner_3" style="margin-bottom:10px;">
                      <input type="text" name="settings[hero_subtitle_3]" value="<?php echo $settings['hero_subtitle_3']; ?>" placeholder="Subtitle" style="margin-bottom:5px;">
                      <input type="text" name="settings[hero_title_3]" value="<?php echo $settings['hero_title_3']; ?>" placeholder="Main Title">
                  </div>
              </div>
              <button type="submit" name="update_site_settings" class="btn-primary">Update Slideshow Banners</button>
          </form>
      </section>

      <section class="dashboard-section" id="inventory-section">
         <div class="section-title"><i class="fas fa-warehouse"></i> Inventory Management</div>
         <div class="table-wrapper">
            <table>
               <thead>
                  <tr>
                     <th>Product</th>
                     <th>Category</th>
                     <th>Price</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                  $select_products = mysqli_query($conn, "SELECT * FROM `products` ORDER BY id DESC LIMIT 10");
                  while($row = mysqli_fetch_assoc($select_products)){
                  ?>
                  <tr>
                     <td style="display: flex; align-items: center; gap: 10px;">
                        <img src="uploaded_img/<?php echo $row['image']; ?>" height="40" width="40" style="border-radius: 8px; object-fit: cover;">
                        <?php echo $row['name']; ?>
                     </td>
                     <td><span class="badge" style="background: #f1f5f9; color: #475569;"><?php echo $row['category']; ?></span></td>
                     <td><b>৳<?php echo $row['price']; ?></b></td>
                     <td>
                        <a href="admin_page.php?delete=<?php echo $row['id']; ?>" style="color:var(--danger);" onclick="return confirm('Delete this product?');"><i class="fas fa-trash-alt"></i></a>
                     </td>
                  </tr>
                  <?php } ?>
               </tbody>
            </table>
         </div>
      </section>

      <section class="dashboard-section" id="orders-section">
         <div class="section-title"><i class="fas fa-shopping-cart"></i> Recent Orders</div>
         <div class="table-wrapper">
            <table>
               <thead>
                  <tr>
                     <th>Customer</th>
                     <th>Details</th>
                     <th>Amount</th>
                     <th>Status</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                  $select_orders = mysqli_query($conn, "SELECT * FROM `orders` ORDER BY id DESC");
                  while($fetch_orders = mysqli_fetch_assoc($select_orders)){
                      $st_class = ($fetch_orders['payment_status'] == 'pending') ? 'background:#fff7ed; color:#c2410c;' : 'background:#f0fdf4; color:#16a34a;';
                  ?>
                  <tr>
                     <td>
                        <b><?php echo $fetch_orders['name']; ?></b><br>
                        <small><?php echo $fetch_orders['number']; ?></small>
                     </td>
                     <td>
                        <small><?php echo $fetch_orders['total_products']; ?></small><br>
                        <span style="font-size: 11px; color: #94a3b8;"><?php echo $fetch_orders['method']; ?></span>
                     </td>
                     <td><b style="color: var(--primary);">৳<?php echo $fetch_orders['total_price']; ?></b></td>
                     <td>
                        <form action="" method="post">
                           <input type="hidden" name="order_id" value="<?php echo $fetch_orders['id']; ?>">
                           <select name="update_payment" onchange="this.form.submit()" style="padding: 5px; font-size: 12px; width: auto; border-radius: 5px; <?php echo $st_class; ?>">
                              <option value="" selected disabled><?php echo strtoupper($fetch_orders['payment_status']); ?></option>
                              <option value="pending">PENDING</option>
                              <option value="completed">COMPLETED</option>
                           </select>
                           <input type="hidden" name="update_order">
                        </form>
                     </td>
                     <td>
                        <a href="admin_page.php?delete_order=<?php echo $fetch_orders['id']; ?>" style="color:var(--danger);" onclick="return confirm('Delete this order?');"><i class="fas fa-times-circle"></i></a>
                     </td>
                  </tr>
                  <?php } ?>
               </tbody>
            </table>
         </div>
      </section>

   </main>

   <script>
   // Order Stats Chart Logic
   const ctx = document.getElementById('orderChart').getContext('2d');
   new Chart(ctx, {
       type: 'line',
       data: {
           labels: <?php echo json_encode($chart_labels); ?>,
           datasets: [{
               label: 'Number of Orders',
               data: <?php echo json_encode($chart_data); ?>,
               borderColor: '#6c5ce7',
               backgroundColor: 'rgba(108, 92, 231, 0.1)',
               borderWidth: 3,
               fill: true,
               tension: 0.4,
               pointRadius: 5,
               pointBackgroundColor: '#6c5ce7'
           }]
       },
       options: {
           responsive: true,
           scales: {
               y: { beginAtZero: true, grid: { display: false } },
               x: { grid: { display: false } }
           },
           plugins: { legend: { display: false } }
       }
   });
   </script>

</body>
</html>