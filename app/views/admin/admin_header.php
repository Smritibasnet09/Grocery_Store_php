<?php

if(isset($message)){
   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

?>

<style>
   /* HEADER STYLES */
   .header {
      background: var(--white);
      box-shadow: var(--shadow-sm);
      position: sticky;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
   }

   .header .flex {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 15px 30px;
      max-width: 1400px;
      margin: 0 auto;
      position: relative;
   }

   .header .logo {
      font-size: 2.4rem;
      font-weight: 800;
      color: var(--brand-red);
      text-decoration: none;
   }

   .header .logo span {
      color: var(--dark);
   }

   .header .navbar {
      display: flex;
      gap: 25px;
   }

   .header .navbar a {
      font-size: 1.6rem;
      color: #666;
      font-weight: 500;
      text-transform: capitalize;
      transition: color 0.3s;
      text-decoration: none;
   }

   .header .navbar a:hover {
      color: var(--brand-red);
   }

   .header .icons {
      display: flex;
      align-items: center;
      gap: 15px;
   }

   .header .icons div,
   .header .icons a {
      font-size: 2rem;
      cursor: pointer;
      color: var(--dark);
      transition: color 0.3s;
      text-decoration: none; 
   }

   .header .icons div:hover,
   .header .icons a:hover {
      color: var(--brand-red);
   }

   .header .profile {
      position: absolute;
      top: 120%;
      right: 20px;
      background: white;
      box-shadow: var(--shadow-md);
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      width: 300px;
      display: none;
      animation: fadeIn 0.2s linear;
      border: 1px solid #eee;
   }

   .header .profile.active {
      display: block;
   }

   .header .profile img {
      height: 100px;
      width: 100px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 15px;
      border: 3px solid var(--brand-red);
   }

   .header .profile p {
      font-size: 1.8rem;
      color: var(--dark);
      margin-bottom: 5px;
      font-weight: 700;
   }

   .header .profile .btn,
   .header .profile .delete-btn,
   .header .profile .option-btn {
       display: block;
       width: 100%;
       margin-top: 10px;
       padding: 10px 0;
       font-size: 1.6rem;
       border-radius: 5px;
       text-align: center;
       cursor: pointer;
       text-decoration: none;
       font-weight: 600;
   }

   .header .profile .btn { background: var(--brand-yellow); color: var(--dark); }
   .header .profile .delete-btn { background: #ffcccc; color: #bd0000; }
   .header .profile .option-btn { background: var(--brand-blue); color: white; }

   #menu-btn { display: none; }

   @media (max-width: 768px) {
      .header .navbar {
         position: absolute;
         top: 99%; left: 0; right: 0;
         background: white;
         border-bottom: 1px solid #eee;
         clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
         flex-direction: column;
         gap: 0;
      }
      .header .navbar.active { clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%); }
      .header .navbar a { display: block; padding: 15px 20px; font-size: 1.8rem; }
      #menu-btn { display: block; }
   }
</style>

<header class="header">

   <div class="flex">

      <a href="index.php?page=admin" class="logo">FreshMart<span>.</span></a>

      <nav class="navbar">
         <a href="index.php?page=admin">Home</a>
         <a href="index.php?page=admin_products">Products</a>
         <a href="index.php?page=admin_orders">Orders</a>
         <a href="index.php?page=admin_users">Users</a>
         <a href="index.php?page=admin_contacts">Messages</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <a href="index.php?page=admin_update_profile" class="fas fa-user"></a>
      </div>

      <div class="profile">
         <?php
           
            $profile_name = "Admin";
            $profile_image = "";
            
            if(isset($admin_id)){
                $select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
                $select_profile->execute([$admin_id]);
                if($select_profile->rowCount() > 0){
                    $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
                    $profile_name = $fetch_profile['name'];
                    $profile_image = $fetch_profile['image'];
                }
            }
         ?>
         
         <?php if($profile_image != ''): ?>
            <img src="/grocery_store/uploaded_img/<?= $profile_image; ?>" alt="">
         <?php else: ?>
             <img src="/grocery_store/images/user-icon.png" alt="">
         <?php endif; ?>
         
         <p><?= $profile_name; ?></p>
         <a href="index.php?page=admin_update_profile" class="btn">update profile</a>
         <a href="index.php?page=logout" class="delete-btn">logout</a>
         <div class="flex-btn">
            <a href="index.php?page=admin_login" class="option-btn">login</a>
            <a href="index.php?page=register" class="option-btn">register</a>
         </div>
      </div>

   </div>

</header>
