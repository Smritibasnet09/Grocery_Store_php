<?php

@include dirname(__DIR__, 2) . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:index.php?page=admin_login');
   exit();
}

if(isset($_POST['update_order'])){

   $order_id = $_POST['order_id'];
   $update_payment = isset($_POST['update_payment']) ? filter_var($_POST['update_payment'], FILTER_SANITIZE_STRING) : '';

   if(!empty($update_payment)){
       $update_orders = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
       $update_orders->execute([$update_payment, $order_id]);
       $message[] = 'Payment status updated!';
   }
}

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $delete_orders = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
   $delete_orders->execute([$delete_id]);
   header('location:index.php?page=admin_orders');
   exit();

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Orders - FreshMart Admin</title>

  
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
         grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
         gap: 25px;
      }

      .order-card {
         background: var(--white);
         border-radius: 12px;
         padding: 25px;
         box-shadow: var(--shadow-sm);
         border: 1px solid #eee;
         transition: 0.3s;
         position: relative;
         overflow: hidden;
      }

      .order-card:hover {
         transform: translateY(-5px);
         box-shadow: var(--shadow-md);
         border-color: var(--brand-red);
      }
      
      .order-card::before {
          content: '';
          position: absolute;
          top: 0; left: 0; width: 4px; height: 100%;
          background: var(--brand-red);
      }

      .oc-header {
         display: flex;
         justify-content: space-between;
         align-items: center;
         margin-bottom: 15px;
         border-bottom: 1px solid #f0f0f0;
      }
      .oc-id {
         font-size: 1.5rem;
         font-weight: 700;
         color: var(--brand-red);
      }

      .oc-date {
         font-size: 1.25rem;
         color: #777;
      }

      .oc-row {
         font-size: 1.4rem;
         color: #444;
         margin-bottom: 12px;
         display: flex;
         justify-content: space-between;
         align-items: center;
      }

      .oc-row span {
         font-weight: 700;
         color: var(--dark);
      }
      
      .oc-products {
          background: #f9f9f9;
          padding: 12px;
          border-radius: 8px;
          border: 1px solid #eee;
          font-size: 1.35rem;
          color: #555;
          margin: 15px 0;
          line-height: 1.6;
      }

      .oc-form {
         margin-top: 20px;
         padding-top: 15px;
         border-top: 1px dashed #eee;
      }

      .oc-select {
         width: 100%;
         padding: 12px;
         border: 1px solid #ddd;
         border-radius: 8px;
         background: #fff;
         font-size: 1.4rem;
         color: var(--dark);
         margin-bottom: 15px;
         cursor: pointer;
         box-shadow: inset 0 1px 3px rgba(0,0,0,0.02);
      }

      .oc-actions {
         display: flex;
         gap: 12px;
      }

      .btn-update {
         flex: 1;
         background: var(--brand-red);
         color: white;
         padding: 10px;
         border-radius: 6px;
         font-size: 1.3rem;
         font-weight: 600;
         text-align: center;
         cursor: pointer;
         transition: 0.3s;
      }

      .btn-update:hover {
         background: var(--brand-hover);
      }

      .btn-delete {
         flex: 1;
         background: #ffebee;
         color: #c62828;
         padding: 10px;
         border-radius: 6px;
         font-size: 1.3rem;
         font-weight: 600;
         text-align: center;
         cursor: pointer;
         transition: 0.3s;
         border: 1px solid #ef9a9a;
      }

      .btn-delete:hover {
         background: #c62828;
         color: white;
      }

      .status-badge {
         padding: 3px 8px;
         border-radius: 4px;
         font-size: 1.1rem;
         font-weight: 700;
         text-transform: uppercase;
      }

      .status-pending { background: #fff3e0; color: #ef6c00; }
      .status-completed { background: #e8f5e9; color: #2e7d32; }

      .empty-state {
         text-align: center;
         grid-column: 1 / -1;
         padding: 50px;
         background: white;
         border-radius: 12px;
         color: #999;
      }

      .empty-state i { font-size: 4rem; margin-bottom: 15px; color: #ddd; }

      @media (max-width: 500px) {
         .grid-container { grid-template-columns: 1fr; }
      }
   </style>

</head>
<body>

<?php include 'admin_header.php'; ?>
   
<section class="placed-orders">

   <div class="section-header">
      <h1><i class="fas fa-list-alt"></i> Placed Orders</h1>
   </div>

   <div class="grid-container">

      <?php
         $select_orders = $conn->prepare("SELECT * FROM `orders` ORDER BY id DESC");
         $select_orders->execute();
         if($select_orders->rowCount() > 0){
            while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
      ?>
      <div class="order-card">
         <div class="oc-header">
            <div class="oc-id">Order #<?= $fetch_orders['id']; ?></div>
            <div class="oc-date"><?= $fetch_orders['placed_on']; ?></div>
         </div>

         <div class="oc-row">Customer <span><?= htmlspecialchars($fetch_orders['name']); ?></span></div>
         <div class="oc-row">Phone <span><?= htmlspecialchars($fetch_orders['number']); ?></span></div>
         <div class="oc-row">Method <span><?= htmlspecialchars($fetch_orders['method']); ?></span></div>
         <div class="oc-row">Total Products <span><?= $fetch_orders['total_products']; ?></span></div>
         <div class="oc-row">
            Current Status 
            <span class="status-badge <?= $fetch_orders['payment_status'] == 'completed' ? 'status-completed' : 'status-pending' ?>">
               <?= $fetch_orders['payment_status']; ?>
            </span>
         </div>
         
         <div class="oc-products">
             <strong>Address:</strong> <?= htmlspecialchars($fetch_orders['address']); ?>
         </div>

         <div class="oc-row" style="font-size: 1.5rem; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #eee;">
             Total Amount <span style="color: var(--brand-red); font-weight: 700;">Rs. <?= number_format($fetch_orders['total_price']); ?>/-</span>
         </div>

         <form action="" method="POST" class="oc-form">
            <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
            <select name="update_payment" class="oc-select">
               <option value="" selected disabled>Changed Status?</option>
               <option value="pending">Pending</option>
               <option value="completed">Completed</option>
            </select>
            <div class="oc-actions">
               <input type="submit" name="update_order" class="btn-update" value="Update">
               <a href="index.php?page=admin_orders&delete=<?= $fetch_orders['id']; ?>" class="btn-delete" onclick="return confirm('Delete this order completely?');">Delete</a>
            </div>
         </form>
      </div>
      <?php
         }
      }else{
         echo '
         <div class="empty-state">
            <i class="fas fa-shopping-basket"></i>
            <h2>No orders placed yet!</h2>
         </div>';
      }
      ?>

   </div>

</section>

<script src="js/script.js"></script>

</body>
</html>