<?php

@include dirname(__DIR__, 2) . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:index.php?page=admin_login');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard - FreshMart Admin</title>


   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
   
  
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

   <style>
      :root {
         --brand-red: #A01239;
         --brand-hover: #7f0e2d;
         --brand-yellow: #FFC107;
         --brand-blue: #00A8C6;
         --dark: #2d2d2d;
         --light: #f6f6f6;
         --white: #ffffff;
         --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.05);
         --shadow-md: 0 5px 20px rgba(0, 0, 0, 0.08);
      }

      * {
         font-family: 'Poppins', sans-serif;
         margin: 0;
         padding: 0;
         box-sizing: border-box;
         outline: none;
         border: none;
         text-decoration: none;
      }

      html {
         font-size: 62.5%;
         overflow-x: hidden;
         scroll-behavior: smooth;
      }

      body {
         background: var(--light);
         min-height: 100vh;
      }

      section {
         padding: 30px;
         max-width: 1400px;
         margin: 0 auto;
      }

      /* Welcome Banner */
      .welcome-banner {
         background: linear-gradient(135deg, var(--brand-red) 0%, var(--brand-hover) 100%);
         border-radius: 20px;
         padding: 40px 50px;
         color: white;
         position: relative;
         overflow: hidden;
         box-shadow: var(--shadow-md);
         margin-bottom: 40px;
         display: flex;
         align-items: center;
         justify-content: space-between;
      }

      .welcome-banner::after {
         content: '';
         position: absolute;
         top: -50%; right: -10%;
         width: 500px; height: 500px;
         background: rgba(255, 255, 255, 0.05);
         border-radius: 50%;
         pointer-events: none;
      }

      .banner-content { position: relative; z-index: 2; max-width: 600px; }
      .banner-subtitle { font-size: 1.6rem; font-weight: 500; opacity: 0.9; margin-bottom: 5px; display: flex; align-items: center; gap: 10px; }
      .banner-title { font-size: 4.2rem; font-weight: 800; margin-bottom: 15px; line-height: 1.2; }
      .banner-desc { font-size: 1.6rem; line-height: 1.6; opacity: 0.9; margin-bottom: 25px; }

      .btn-banner {
         background: var(--brand-yellow);
         color: var(--dark);
         padding: 15px 35px;
         border-radius: 50px;
         font-size: 1.6rem;
         font-weight: 700;
         display: inline-flex;
         align-items: center;
         gap: 10px;
         transition: transform 0.3s, box-shadow 0.3s;
         box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      }

      .btn-banner:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.15); background: #ffca2c; }

      .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 50px; }
      .stat-card-new { background: var(--white); border-radius: 16px; padding: 25px; display: flex; align-items: center; gap: 25px; box-shadow: var(--shadow-sm); transition: transform 0.3s; }
      .stat-card-new:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }

      .sc-icon-box { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 2.4rem; }
      .sc-icon-green { background: #e8f5e9; color: #2e7d32; }
      .sc-icon-blue { background: #e3f2fd; color: #1565c0; }
      .sc-icon-orange { background: #fff3e0; color: #ef6c00; }

      .sc-info h4 { color: #666; font-size: 1.4rem; font-weight: 500; margin-bottom: 5px; }
      .sc-info .sc-value { color: var(--dark); font-size: 2.8rem; font-weight: 700; line-height: 1; }

     
      .section-title { 
         font-size: 2.4rem; 
         font-weight: 700; 
         color: var(--dark); 
         margin-bottom: 25px; 
         padding: 0 30px; 
         max-width: 1400px; 
         margin: 0 auto 25px auto; 
      }
      
      .qa-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }

      .qa-card {
         background: var(--white);
         border-radius: 16px;
         padding: 25px;
         display: flex;
         align-items: center;
         justify-content: space-between;
         box-shadow: var(--shadow-sm);
         transition: all 0.3s ease;
         border: 1px solid transparent;
         cursor: pointer;
      }

      .qa-card:hover { border-color: var(--brand-red); box-shadow: var(--shadow-md); transform: translateY(-5px); }
      .qa-left { display: flex; align-items: center; gap: 20px; }
      .qa-icon { width: 50px; height: 50px; border-radius: 12px; background: #fdf2f2; color: var(--brand-red); display: flex; align-items: center; justify-content: center; font-size: 2rem; transition: 0.3s; }
      .qa-card:hover .qa-icon { background: var(--brand-red); color: white; }

      .qa-text h3 { font-size: 1.6rem; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
      .qa-text p { font-size: 1.3rem; color: #666; }
      .qa-arrow { color: #666; font-size: 1.4rem; transition: 0.3s; }
      .qa-card:hover .qa-arrow { transform: translateX(5px); color: var(--brand-red); }

      .qa-icon.users { background: #e3f2fd; color: #1565c0; }
      .qa-card:hover .qa-icon.users { background: #1565c0; color: white; }
      .qa-icon.msgs { background: #e8f5e9; color: #2e7d32; }
      .qa-card:hover .qa-icon.msgs { background: #2e7d32; color: white; }

      @media (max-width: 768px) {
         .welcome-banner { flex-direction: column; text-align: center; padding: 30px; }
         .banner-content { margin-bottom: 20px; }
         .banner-subtitle { justify-content: center; }
         .section-title { padding: 0 20px; } 
      }
   </style>

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<div class="dashboard-container">

   <!-- 1. WELCOME BANNER -->
   <section class="welcome-banner">
      <div class="banner-content">
         <div class="banner-subtitle"><i class="fas fa-star"></i> Welcome back!</div>
         <h1 class="banner-title">Admin Dashboard</h1>
         <p class="banner-desc">Manage your store efficiently. Check your latest orders, manage products, and respond to customer messages all in one place.</p>
         <a href="index.php?page=home" target="_blank" class="btn-banner">
            Visit Website <i class="fas fa-arrow-right"></i>
         </a>
      </div>
      
      <div class="banner-img">

      </div>
   </section>

  
   <section class="stats-grid">
    
      <?php
     
         $pend_total = 0;
         $sel_pend = $conn->prepare("SELECT total_price FROM `orders` WHERE payment_status = ?");
         $sel_pend->execute(['pending']);
         while($frow = $sel_pend->fetch(PDO::FETCH_ASSOC)){ $pend_total += $frow['total_price']; }

      
         $comp_total = 0;
         $sel_comp = $conn->prepare("SELECT total_price FROM `orders` WHERE payment_status = ?");
         $sel_comp->execute(['completed']);
         while($frow = $sel_comp->fetch(PDO::FETCH_ASSOC)){ $comp_total += $frow['total_price']; }
         
      
         $sel_orders = $conn->prepare("SELECT * FROM `orders`");
         $sel_orders->execute();
         $cnt_orders = $sel_orders->rowCount();
         
       
         $sel_prods = $conn->prepare("SELECT * FROM `products`");
         $sel_prods->execute();
         $cnt_prods = $sel_prods->rowCount();
      ?>

     
      <div class="stat-card-new">
         <div class="sc-icon-box sc-icon-green">
            <i class="fas fa-coins"></i>
         </div>
         <div class="sc-info">
            <h4>Total Revenue</h4>
            <div class="sc-value">Rs. <?= number_format($comp_total); ?></div> <!-- Simplified number -->
         </div>
      </div>

 
      <div class="stat-card-new">
         <div class="sc-icon-box sc-icon-orange">
            <i class="fas fa-clock"></i>
         </div>
         <div class="sc-info">
            <h4>Pending Amount</h4>
            <div class="sc-value">Rs. <?= number_format($pend_total); ?></div>
         </div>
      </div>

      
      <div class="stat-card-new">
         <div class="sc-icon-box sc-icon-blue">
            <i class="fas fa-box"></i>
         </div>
         <div class="sc-info">
            <h4>Total Orders</h4>
            <div class="sc-value"><?= $cnt_orders; ?></div>
         </div>
      </div>
   </section>


   <h2 class="section-title">Quick Actions</h2>
   
   <section class="qa-grid">
      
   
      <a href="index.php?page=admin_products" class="qa-card">
         <div class="qa-left">
            <div class="qa-icon">
               <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="qa-text">
               <h3>Manage Products</h3>
               <p><?= $cnt_prods; ?> Items Listed</p>
            </div>
         </div>
         <div class="qa-arrow">
            <i class="fas fa-arrow-right"></i>
         </div>
      </a>

     
      <a href="index.php?page=admin_orders" class="qa-card">
         <div class="qa-left">
            <div class="qa-icon users">
               <i class="fas fa-list-alt"></i>
            </div>
            <div class="qa-text">
               <h3>Manage Orders</h3>
               <p>Check order status</p>
            </div>
         </div>
         <div class="qa-arrow">
            <i class="fas fa-arrow-right"></i>
         </div>
      </a>

    
      <?php
         $sel_users = $conn->prepare("SELECT * FROM `users` WHERE user_type = ?");
         $sel_users->execute(['user']);
         $cnt_users = $sel_users->rowCount();
      ?>
      <a href="index.php?page=admin_users" class="qa-card">
         <div class="qa-left">
            <div class="qa-icon users">
               <i class="fas fa-users"></i>
            </div>
            <div class="qa-text">
               <h3>Registered Users</h3>
               <p><?= $cnt_users; ?> Active Users</p>
            </div>
         </div>
         <div class="qa-arrow">
            <i class="fas fa-arrow-right"></i>
         </div>
      </a>

     
      <?php
         $sel_msg = $conn->prepare("SELECT * FROM `message`");
         $sel_msg->execute();
         $cnt_msg = $sel_msg->rowCount();
      ?>
      <a href="index.php?page=admin_contacts" class="qa-card">
         <div class="qa-left">
            <div class="qa-icon msgs">
               <i class="fas fa-envelope"></i>
            </div>
            <div class="qa-text">
               <h3>Messages</h3>
               <p><?= $cnt_msg; ?> New Inquiries</p>
            </div>
         </div>
         <div class="qa-arrow">
            <i class="fas fa-arrow-right"></i>
         </div>
      </a>

   </section>

</div>

<script src="js/script.js"></script>

</body>
</html>