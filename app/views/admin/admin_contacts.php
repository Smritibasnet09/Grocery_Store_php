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
   $delete_message = $conn->prepare("DELETE FROM `message` WHERE id = ?");
   $delete_message->execute([$delete_id]);
   header('location:index.php?page=admin_contacts');
   exit(); // Always exit after redirect

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Customer Messages - FreshMart Admin</title>

  
   <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
   
 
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
      
      .message-count {
          margin-top: 10px;
          color: #777;
          font-size: 1.4rem;
          background: #fff;
          display: inline-block;
          padding: 5px 15px;
          border-radius: 20px;
          box-shadow: var(--shadow-sm);
      }

      .grid-container {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
         gap: 25px;
      }

      .message-card {
         background: var(--white);
         border-radius: 12px;
         padding: 25px;
         box-shadow: var(--shadow-sm);
         border: 1px solid #eee;
         transition: 0.3s;
         position: relative;
         overflow: hidden;
      }

      .message-card:hover {
         transform: translateY(-5px);
         box-shadow: var(--shadow-md);
         border-color: var(--brand-blue);
      }
      
      .message-card::before {
          content: '';
          position: absolute;
          top: 0; left: 0; width: 4px; height: 100%;
          background: linear-gradient(to bottom, var(--brand-red), var(--brand-blue));
      }

      .mc-header {
         display: flex;
         justify-content: space-between;
         align-items: flex-start;
         margin-bottom: 15px;
         padding-bottom: 15px;
         border-bottom: 1px solid #f0f0f0;
      }

      .mc-user h3 {
         font-size: 1.6rem;
         color: var(--dark);
         margin-bottom: 5px;
      }
      
      .mc-user h3 i { color: var(--brand-blue); margin-right: 5px; }

      .mc-user span {
         display: block;
         font-size: 1.2rem;
         color: #666;
         margin-bottom: 2px;
      }
      
      .mc-user span i { color: #888; margin-right: 5px; width: 15px; }

      .mc-id {
         background: #f0f7ff;
         color: var(--brand-blue);
         padding: 3px 8px;
         border-radius: 4px;
         font-size: 1.1rem;
         font-weight: 600;
      }

      .mc-content {
         font-size: 1.3rem;
         color: #555;
         line-height: 1.6;
         background: #fdfdfd;
         padding: 15px;
         border-radius: 8px;
         border: 1px solid #f5f5f5;
         margin-bottom: 20px;
         min-height: 80px;
      }

      .btn-delete {
         display: block;
         width: 100%;
         background: #ffebee;
         color: #c62828;
         padding: 10px;
         border-radius: 6px;
         font-size: 1.3rem;
         font-weight: 600;
         text-align: center;
         cursor: pointer;
         transition: 0.3s;
         border: 1px solid #ffcdd2;
         text-transform: uppercase;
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
         border: 1px solid #eee;
      }
      
      .empty-state i { font-size: 4rem; margin-bottom: 15px; color: #ddd; }
      
      @media (max-width: 500px) {
          .grid-container { grid-template-columns: 1fr; }
      }

   </style>

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="messages">

   <div class="section-header">
      <h1><i class="fas fa-envelope"></i> Customer Messages</h1>
      <?php
         $count_messages = $conn->prepare("SELECT COUNT(*) as total FROM `message`");
         $count_messages->execute();
         $total = $count_messages->fetch(PDO::FETCH_ASSOC)['total'];
      ?>
      <div class="message-count">
         <?= $total ?> Total Message<?= $total != 1 ? 's' : '' ?>
      </div>
   </div>

   <div class="grid-container">

   <?php
      $select_message = $conn->prepare("SELECT * FROM `message` ORDER BY id DESC");
      $select_message->execute();
      if($select_message->rowCount() > 0){
         while($fetch_message = $select_message->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="message-card">
      <div class="mc-header">
         <div class="mc-user">
            <h3><i class="fas fa-user-circle"></i> <?= htmlspecialchars($fetch_message['name']); ?></h3>
            <span><i class="fas fa-envelope"></i> <?= htmlspecialchars($fetch_message['email']); ?></span>
            <span><i class="fas fa-phone"></i> <?= htmlspecialchars($fetch_message['number']); ?></span>
         </div>
         <div class="mc-id">User #<?= $fetch_message['user_id']; ?></div>
      </div>
      
      <div class="mc-content">
         <?= nl2br(htmlspecialchars($fetch_message['message'])); ?>
      </div>
      
      <a href="index.php?page=admin_contacts&delete=<?= $fetch_message['id']; ?>" onclick="return confirm('Delete this message permanently?');" class="btn-delete">
         <i class="fas fa-trash-alt"></i> Delete Message
      </a>
   </div>
   <?php
         }
      }else{
         echo '
         <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h2>No messages yet!</h2>
         </div>';
      }
   ?>

   </div>

</section>

<script src="js/script.js"></script>

</body>
</html>