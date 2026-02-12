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

if(isset($_POST['update_product'])){

   $pid = $_POST['pid'];
   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
   $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);
   $details = filter_var($_POST['details'], FILTER_SANITIZE_STRING);

   $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = dirname(__DIR__, 2) . '/uploaded_img/'.$image;
   $old_image = $_POST['old_image'];

   $update_product = $conn->prepare("UPDATE `products` SET name = ?, category = ?, details = ?, price = ? WHERE id = ?");
   $update_product->execute([$name, $category, $details, $price, $pid]);

   $message[] = 'Product updated successfully!';

   if(!empty($image)){
      if($image_size > 2000000){
         $message[] = 'Image size is too large!';
      }else{
         $update_image = $conn->prepare("UPDATE `products` SET image = ? WHERE id = ?");
         $update_image->execute([$image, $pid]);

         if($update_image){
            move_uploaded_file($image_tmp_name, $image_folder);
            if(file_exists(dirname(__DIR__, 2) . '/uploaded_img/'.$old_image)) unlink(dirname(__DIR__, 2) . '/uploaded_img/'.$old_image);
            $message[] = 'Image updated successfully!';
         }
      }
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Product - FreshMart Admin</title>

  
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
         max-width: 800px; 
         margin: 0 auto;
      }

      .section-header {
         text-align: center;
         margin-bottom: 30px;
      }

      .section-header h1 {
         font-size: 2.4rem;
         color: var(--dark);
         text-transform: uppercase;
         font-weight: 700;
      }

      .update-container {
         background: var(--white);
         padding: 40px;
         border-radius: 12px;
         box-shadow: var(--shadow-sm);
         border: 1px solid #eee;
         position: relative;
         overflow: hidden;
      }
      
      .update-container::before {
          content: '';
          position: absolute;
          top: 0; left: 0; width: 100%; height: 4px;
          background: var(--brand-blue);
      }

      .preview-image {
         display: block;
         margin: 0 auto 25px;
         height: 200px;
         object-fit: contain;
         border-radius: 8px;
         border: 1px solid #eee;
         padding: 5px;
      }

      .form-grid {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 20px;
         margin-bottom: 20px;
      }

      .input-group {
         margin-bottom: 15px;
      }

      .input-group label {
         display: block;
         font-size: 1.3rem;
         color: #666;
         margin-bottom: 5px;
         font-weight: 500;
      }

      .input-field {
         width: 100%;
         padding: 10px 12px;
         border: 1px solid #ddd;
         border-radius: 6px;
         font-size: 1.3rem;
         color: var(--dark);
         background: #fff;
         transition: 0.3s;
      }

      .input-field:focus {
         border-color: var(--brand-blue);
         box-shadow: 0 0 0 3px rgba(0, 168, 198, 0.1);
      }
      
      textarea.input-field {
          height: 120px;
          resize: none;
      }

      .actions {
         display: flex;
         gap: 15px;
         margin-top: 20px;
      }

      .btn-update {
         flex: 1;
         background: var(--brand-blue);
         color: white;
         padding: 12px;
         border-radius: 6px;
         font-size: 1.4rem;
         font-weight: 600;
         cursor: pointer;
         text-transform: uppercase;
      }
      
      .btn-update:hover {
          background: #008fa8;
      }

      .btn-back {
         flex: 1;
         background: #eee;
         color: var(--dark);
         padding: 12px;
         border-radius: 6px;
         font-size: 1.4rem;
         font-weight: 600;
         cursor: pointer;
         text-align: center;
         text-transform: uppercase;
      }
      
      .btn-back:hover {
          background: #ddd;
      }

      @media (max-width: 600px) {
         .form-grid { grid-template-columns: 1fr; }
      }
   </style>

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="update-product">

   <div class="section-header">
      <h1><i class="fas fa-edit"></i> Update Product</h1>
   </div>

   <?php
      $update_id = $_GET['update'];
      $select_products = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
      $select_products->execute([$update_id]);
      if($select_products->rowCount() > 0){
         while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){ 
   ?>

   <div class="update-container">
      <form action="" method="post" enctype="multipart/form-data">
         <input type="hidden" name="old_image" value="<?= $fetch_products['image']; ?>">
         <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
         
         <?php if($fetch_products['image'] != ''): ?>
            <img src="/grocery_store/uploaded_img/<?= $fetch_products['image']; ?>" class="preview-image" alt="">
         <?php endif; ?>
         
         <div class="form-grid">
            <div class="input-group">
               <label>Product Name</label>
               <input type="text" name="name" class="input-field" required placeholder="enter product name" value="<?= $fetch_products['name']; ?>">
            </div>

            <div class="input-group">
               <label>Product Price</label>
               <input type="number" name="price" min="0" class="input-field" required placeholder="enter product price" value="<?= $fetch_products['price']; ?>">
            </div>

            <div class="input-group">
               <label>Category</label>
               <select name="category" class="input-field" required>
                  <option value="<?= $fetch_products['category']; ?>" selected><?= $fetch_products['category']; ?></option>
                  <option value="vegitables">Vegetables</option>
                  <option value="fruits">Fruits</option>
                  <option value="meat">Meat</option>
                  <option value="fish">Fish</option>
                  <option value="beverages">Beverages</option>
                  <option value="dry_fruits">Dry Fruits</option>
               </select>
            </div>

            <div class="input-group">
                <label>Update Image</label>
                <input type="file" name="image" class="input-field" accept="image/jpg, image/jpeg, image/png">
            </div>
         </div>

         <div class="input-group">
            <label>Product Description</label>
            <textarea name="details" class="input-field" required placeholder="enter product details" cols="30" rows="10"><?= $fetch_products['details']; ?></textarea>
         </div>
         
         <div class="actions">
            <input type="submit" class="btn-update" value="Update Product" name="update_product">
            <a href="index.php?page=admin_products" class="btn-back">Go Back</a>
         </div>
         
      </form>
   </div>

   <?php
         }
      }else{
         echo '<p class="empty">no product found!</p>';
      }
   ?>

</section>

<script src="js/script.js"></script>

</body>
</html>