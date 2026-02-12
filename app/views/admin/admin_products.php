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

if(isset($_POST['add_product'])){

   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $price = filter_var($_POST['price'], FILTER_SANITIZE_STRING);
   $category = filter_var($_POST['category'], FILTER_SANITIZE_STRING);
   $details = filter_var($_POST['details'], FILTER_SANITIZE_STRING);

   $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = dirname(__DIR__, 2) . '/uploaded_img/'.$image;

   $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
   $select_products->execute([$name]);

   if($select_products->rowCount() > 0){
      $message[] = 'Product name already exists!';
   }else{

      $insert_products = $conn->prepare("INSERT INTO `products`(name, category, details, price, image) VALUES(?,?,?,?,?)");
      $insert_products->execute([$name, $category, $details, $price, $image]);

      if($insert_products){
         if($image_size > 2000000){
            $message[] = 'Image size is too large!';
         }else{
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'New product added successfully!';
         }
      }
   }
};

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $select_delete_image = $conn->prepare("SELECT image FROM `products` WHERE id = ?");
   $select_delete_image->execute([$delete_id]);
   $fetch_delete_image = $select_delete_image->fetch(PDO::FETCH_ASSOC);
   
   if($fetch_delete_image){
       $image_path = dirname(__DIR__, 2) . '/uploaded_img/'.$fetch_delete_image['image'];
       if(file_exists($image_path)) unlink($image_path);
   }
   
   $delete_products = $conn->prepare("DELETE FROM `products` WHERE id = ?");
   $delete_products->execute([$delete_id]);
   
   $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE pid = ?");
   $delete_wishlist->execute([$delete_id]);
   
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
   $delete_cart->execute([$delete_id]);
   
   header('location:index.php?page=admin_products');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Products - FreshMart Admin</title>

 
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
         padding: 20px;
         max-width: 1200px;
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
      
      .section-header p {
          color: #666;
          font-size: 1.4rem;
          margin-top: 5px;
      }

      /* === ADD PRODUCT FORM === */
      .add-product-container {
         background: var(--white);
         padding: 30px;
         border-radius: 12px;
         box-shadow: var(--shadow-sm);
         max-width: 700px;
         margin: 0 auto 40px;
         position: relative;
         overflow: hidden;
         border: 1px solid #eee;
      }
      
      .add-product-container::before {
          content: '';
          position: absolute;
          top: 0; left: 0; width: 100%; height: 3px;
          background: linear-gradient(90deg, var(--brand-red), var(--brand-yellow));
      }

      .form-grid {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 15px;
         margin-bottom: 15px;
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
         resize: none;
         height: 100px;
      }

      .btn-submit {
         display: block;
         width: 100%;
         background: var(--brand-red);
         color: white;
         font-size: 1.4rem;
         font-weight: 600;
         text-transform: uppercase;
         padding: 12px;
         border-radius: 6px;
         cursor: pointer;
         transition: 0.3s;
         margin-top: 10px;
      }

      .btn-submit:hover {
         background: var(--brand-hover);
      }

   
      .prod-grid {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
         gap: 20px;
      }

      .prod-card {
         background: var(--white);
         border-radius: 10px;
         padding: 15px;
         box-shadow: var(--shadow-sm);
         position: relative;
         transition: 0.3s;
         border: 1px solid #eee;
      }

      .prod-card:hover {
         transform: translateY(-3px);
         box-shadow: var(--shadow-md);
      }

      .pc-price-tag {
         position: absolute;
         top: 15px;
         left: 15px;
         background: var(--brand-red);
         color: white;
         padding: 4px 10px;
         border-radius: 4px;
         font-size: 1.2rem;
         font-weight: 600;
         z-index: 10;
      }

      .pc-img-wrap {
         height: 180px;
         width: 100%;
         display: flex;
         align-items: center;
         justify-content: center;
         margin-bottom: 15px;
         overflow: hidden;
         border-radius: 6px;
         background: #fff;
      }

      .pc-img-wrap img {
         height: 100%;
         object-fit: contain;
         transition: 0.3s;
      }

      .prod-card:hover .pc-img-wrap img {
         transform: scale(1.05);
      }

      .pc-cat {
         color: var(--brand-blue);
         font-size: 1.1rem;
         text-transform: uppercase;
         font-weight: 600;
         letter-spacing: 0.5px;
         margin-bottom: 3px;
      }

      .pc-name {
         font-size: 1.5rem;
         color: var(--dark);
         font-weight: 600;
         margin-bottom: 8px;
         white-space: nowrap;
         overflow: hidden;
         text-overflow: ellipsis;
      }

      .pc-details {
         font-size: 1.2rem;
         color: #777;
         line-height: 1.4;
         height: 38px;
         overflow: hidden;
         display: -webkit-box;
         -webkit-line-clamp: 2;
         -webkit-box-orient: vertical;
         margin-bottom: 15px;
      }

      .pc-actions {
         display: flex;
         gap: 8px;
      }

      .btn-action {
         flex: 1;
         padding: 8px;
         border-radius: 6px;
         font-size: 1.3rem;
         font-weight: 500;
         text-align: center;
         text-transform: capitalize;
         cursor: pointer;
         transition: 0.3s;
         text-decoration: none;
      }

      .btn-edit {
         background: #f0f7ff;
         color: var(--brand-blue);
         border: 1px solid #cce4ff;
      }

      .btn-edit:hover {
         background: var(--brand-blue);
         color: white;
         border-color: var(--brand-blue);
      }

      .btn-delete {
         background: #fff0f0;
         color: #e74c3c;
         border: 1px solid #ffdcdc;
      }

      .btn-delete:hover {
         background: #e74c3c;
         color: white;
         border-color: #e74c3c;
      }

      .empty-state {
         grid-column: 1 / -1;
         padding: 40px;
         text-align: center;
         background: white;
         border-radius: 12px;
         color: #999;
         border: 1px solid #eee;
      }

      .empty-state i {
         font-size: 4rem;
         margin-bottom: 15px;
         color: #ddd;
      }

      @media (max-width: 768px) {
         .form-grid { grid-template-columns: 1fr; }
         .pc-actions { flex-direction: column; }
      }
   </style>

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="add-product-section">
   
   <div class="section-header">
      <h1><i class="fas fa-plus-circle"></i> Add New Product</h1>
      <p>Fill out the details below to add a new item to your store.</p>
   </div>

   <div class="add-product-container">
      <form action="" method="POST" enctype="multipart/form-data">
         <div class="form-grid">
            
            <div class="input-group">
               <label>Product Name</label>
               <input type="text" name="name" class="input-field" required placeholder="Ex: Fresh Organic Apple">
            </div>

            <div class="input-group">
               <label>Product Price</label>
               <input type="number" min="0" name="price" class="input-field" required placeholder="Ex: 500">
            </div>

            <div class="input-group">
               <label>Category</label>
               <select name="category" class="input-field" required>
                  <option value="" selected disabled>Select a category</option>
                  <option value="vegitables">Vegetables</option>
                  <option value="fruits">Fruits</option>
                  <option value="meat">Meat</option>
                  <option value="fish">Fish</option>
                  <option value="beverages">Beverages</option>
                  <option value="dry_fruits">Dry Fruits</option>
               </select>
            </div>

            <div class="input-group">
               <label>Product Image</label>
               <input type="file" name="image" class="input-field" required accept="image/jpg, image/jpeg, image/png">
            </div>

         </div>

         <div class="input-group">
            <label>Product Description</label>
            <textarea name="details" class="input-field" required placeholder="Enter benefits, weight details, etc..."></textarea>
         </div>

         <input type="submit" class="btn-submit" value="Add Product" name="add_product">
      </form>
   </div>

</section>


<section class="show-products-section">

   <div class="section-header">
      <h1><i class="fas fa-box-open"></i> Existing Inventory</h1>
      <p>Manage pricing, details, or remove items from the store.</p>
   </div>

   <div class="prod-grid">

   <?php
      $show_products = $conn->prepare("SELECT * FROM `products` ORDER BY id DESC");
      $show_products->execute();
      if($show_products->rowCount() > 0){
         while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){  
         
            $p_name_lower = strtolower($fetch_products['name']);
            $img_name = $fetch_products['image'];
            $img_src = "/grocery_store/uploaded_img/" . $img_name;
            
          
            $keyword_map = [
                'apple' => 'apple.png', 'banana' => 'banana.png', 'orange' => 'orange.png', 
                'strawberry' => 'strawberry.png', 'watermelon' => 'watermelon.png', 
                'grapes' => 'green grapes.png', 'lichi' => 'lichi.png', 'tomato' => 'tomato.png',
                'capsicum' => 'Capsicum.png', 'carrot' => 'carrot.png', 'cabbage' => 'cabbage.png',
                'broccoli' => 'broccoli.png', 'cauliflower' => 'cauliflower.png', 'pepper' => 'red papper.png',
                'rice' => 'bagmati rice.png', 'bread' => 'brown bread.png', 'tea' => 'tea.png',
                'oil' => 'sunflower oil.png', 'chicken' => 'chicken.png', 'beef' => 'beaf steak.png',
                'steak' => 'beaf steak.png', 'fish' => 'salmon fish.png', 'coke' => 'coke.png',
                'fanta' => 'fanta.png', 'prime' => 'prime.png', 'dairy milk' => 'dairy milk.png',
                'silk' => 'dairy milk.png', 'chocolate' => 'dairy milk.png', 'juice' => 'mango juice.png',
                'milk' => 'milk.png', 'cream' => 'facecream.png', 'wash' => 'facewash.png',
                'vaseline' => 'vaseline.png', 'lotion' => 'moistuzer.png', 'cooker' => 'cooker.png',
                'plate' => 'plates.png', 'pot' => 'pot.png', 'egg' => 'grocery.jpeg'
            ];

          
            $matched = false;
            foreach ($keyword_map as $key => $file) {
                if (strpos($p_name_lower, $key) !== false) {
                    $img_src = "/grocery_store/public/images/" . str_replace(' ', '%20', $file);
                    $matched = true;
                    break;
                }
            }

          
            if (!$matched) {
                $static_imgs = ['apple.png', 'banana.png', 'orange.png', 'strawberry.png', 'watermelon.png', 'green grapes.png', 'blue grapes.png', 'lichi.png', 'tomato.png', 'Capsicum.png', 'carrot.png', 'cabbage.png', 'broccoli.png', 'cauliflower.png', 'red papper.png', 'bagmati rice.png', 'brown bread.png', 'tea.png', 'sunflower oil.png', 'chicken.png', 'chicken leg pieces.png', 'beaf steak.png', 'salmon fish.png', 'oily fishes.png', 'semon fish.png', 'coke.png', 'fanta.png', 'prime.png', 'dairy milk.png', 'mango juice.png', 'milk.png', 'facecream.png', 'facewash.png', 'joy cream.png', 'moistuzer.png', 'vaseline.png', 'cooker.png', 'plates.png', 'pot.png', 'spoon.png'];
                if (in_array($img_name, $static_imgs)) {
                    $img_src = "/grocery_store/public/images/" . str_replace(' ', '%20', $img_name);
                }
            }
   ?>
   <div class="prod-card">
      <div class="pc-price-tag">Rs. <?= number_format($fetch_products['price']); ?>/-</div>
      
      <div class="pc-img-wrap">
         <img src="<?= $img_src; ?>" 
              onerror="this.src='/grocery_store/public/images/orange.png'" 
              alt="<?= htmlspecialchars($fetch_products['name']); ?>">
      </div>
      
      <div class="pc-cat"><?= htmlspecialchars($fetch_products['category']); ?></div>
      <div class="pc-name"><?= htmlspecialchars($fetch_products['name']); ?></div>
      <div class="pc-details"><?= htmlspecialchars($fetch_products['details']); ?></div>
      
      <div class="pc-actions">
         <a href="index.php?page=admin_update_product&update=<?= $fetch_products['id']; ?>" class="btn-action btn-edit">
            <i class="fas fa-edit"></i> Update
         </a>
         <a href="index.php?page=admin_products&delete=<?= $fetch_products['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Are you sure you want to delete this product?');">
            <i class="fas fa-trash"></i> Delete
         </a>
      </div>
   </div>
   <?php
      }
   }else{
      echo '
      <div class="empty-state">
         <i class="fas fa-box-open"></i>
         <h2>No products added yet!</h2>
         <p>Use the form above to add your first product.</p>
      </div>';
   }
   ?>

   </div>

</section>

<script src="js/script.js"></script>

</body>
</html>