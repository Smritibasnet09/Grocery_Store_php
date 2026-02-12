<?php

@include dirname(__DIR__, 2) . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:index.php?page=admin_login');
   exit();
};

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $delete_users = $conn->prepare("DELETE FROM `users` WHERE id = ?");
   $delete_users->execute([$delete_id]);
   header('location:index.php?page=admin_users');
   exit();

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Users Accounts - FreshMart Admin</title>

   <!-- Google Fonts - Poppins -->
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
   
   <!-- Font Awesome -->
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

      .section-header {
         text-align: center;
         margin-bottom: 40px;
      }

      .section-header h1 {
         font-size: 2.4rem;
         color: var(--dark);
         text-transform: uppercase;
         font-weight: 700;
      }

      .grid-container {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
         gap: 25px;
      }

      .user-card {
         background: var(--white);
         border-radius: 12px;
         padding: 30px;
         box-shadow: var(--shadow-sm);
         border: 1px solid #eee;
         transition: 0.3s;
         text-align: center;
         position: relative;
         overflow: hidden;
      }

      .user-card:hover {
         transform: translateY(-5px);
         box-shadow: var(--shadow-md);
         border-color: var(--brand-blue);
      }

      .user-card::before {
         content: '';
         position: absolute;
         top: 0; left: 0; width: 100%; height: 4px;
         background: linear-gradient(90deg, var(--brand-blue), var(--brand-red));
      }

      .uc-img {
         width: 100px;
         height: 100px;
         border-radius: 50%;
         object-fit: cover;
         margin-bottom: 15px;
         border: 3px solid #f0f0f0;
         padding: 3px;
      }

      .uc-name {
         font-size: 1.8rem;
         font-weight: 700;
         color: var(--dark);
         margin-bottom: 5px;
      }

      .uc-type {
         display: inline-block;
         padding: 4px 12px;
         border-radius: 50px;
         font-size: 1.2rem;
         font-weight: 600;
         margin-bottom: 15px;
         text-transform: uppercase;
      }

      .type-admin { background: #fff3e0; color: #ef6c00; }
      .type-user { background: #e3f2fd; color: #1565c0; }

      .uc-info {
         font-size: 1.3rem;
         color: #666;
         margin-bottom: 8px;
         background: #f9f9f9;
         padding: 8px;
         border-radius: 6px;
      }
      
      .uc-info span {
          color: var(--dark);
          font-weight: 600;
      }

      .btn-delete {
         display: block;
         width: 100%;
         background: #ffebee;
         color: #c62828;
         padding: 10px;
         border-radius: 6px;
         font-size: 1.4rem;
         font-weight: 600;
         margin-top: 15px;
         cursor: pointer;
         transition: 0.3s;
         border: 1px solid #ffcdd2;
      }

      .btn-delete:hover {
         background: #c62828;
         color: white;
         border-color: #c62828;
      }
      
      .empty-state {
         text-align: center;
         grid-column: 1 / -1;
         padding: 50px;
         background: white;
         border-radius: 12px;
         color: #999;
      }
      
      .empty-state i { font-size: 4rem; margin-bottom: 15px; color: #ddd; }

   </style>

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="users">

   <div class="section-header">
      <h1><i class="fas fa-users"></i> User Accounts</h1>
   </div>

   <div class="grid-container">

      <?php
         $select_users = $conn->prepare("SELECT * FROM `users`");
         $select_users->execute();
         if($select_users->rowCount() > 0){
            while($fetch_users = $select_users->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="user-card">
         
         <?php if($fetch_users['image'] != ''): ?>
            <img src="/grocery_store/uploaded_img/<?= $fetch_users['image']; ?>" class="uc-img" alt="">
         <?php else: ?>
             <img src="/grocery_store/images/user-icon.png" class="uc-img" alt="">
         <?php endif; ?>
         
         <div class="uc-name"><?= $fetch_users['name']; ?></div>
         
         <div class="uc-type <?= $fetch_users['user_type'] == 'admin' ? 'type-admin' : 'type-user'; ?>">
            <?= $fetch_users['user_type']; ?>
         </div>
         
         <div class="uc-info">Email: <span><?= $fetch_users['email']; ?></span></div>
         <div class="uc-info">ID: <span>#<?= $fetch_users['id']; ?></span></div>
         
         <a href="index.php?page=admin_users&delete=<?= $fetch_users['id']; ?>" onclick="return confirm('Delete this user?');" class="btn-delete">
             Delete User
         </a>
      </div>
      <?php
         }
      }else{
         echo '
         <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <h2>No accounts found!</h2>
         </div>';
      }
      ?>

   </div>

</section>

<script src="js/script.js"></script>

</body>
</html>