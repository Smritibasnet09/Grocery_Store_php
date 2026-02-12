<?php

@include dirname(__DIR__, 2) . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:admin_login.php');
   exit();
};


$select_profile = $conn->prepare("SELECT * FROM `admin` WHERE id = ?");
$select_profile->execute([$admin_id]);
$fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

if(!$fetch_profile){
    
    session_unset();
    session_destroy();
    header('location:index.php?page=admin_login');
    exit();
}


if(isset($_POST['update_profile'])){

   $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
   $email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);

   $update_profile = $conn->prepare("UPDATE `admin` SET name = ?, email = ? WHERE id = ?");
   $update_profile->execute([$name, $email, $admin_id]);

   $image = filter_var($_FILES['image']['name'], FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = dirname(__DIR__, 2) . '/uploaded_img/'.$image;
   $old_image = $_POST['old_image'];

   if(!empty($image)){
      if($image_size > 2000000){
         $message[] = 'image size is too large!';
      }else{
         $update_image = $conn->prepare("UPDATE `admin` SET image = ? WHERE id = ?");
         $update_image->execute([$image, $admin_id]);
         if($update_image){
            move_uploaded_file($image_tmp_name, $image_folder);
            if(file_exists(dirname(__DIR__, 2) . '/uploaded_img/'.$old_image)) unlink(dirname(__DIR__, 2) . '/uploaded_img/'.$old_image);
            $message[] = 'image updated successfully!';
         };
      };
   };

   $old_pass = $_POST['old_pass'];
   $new_pass = $_POST['new_pass'];
   $confirm_pass = $_POST['confirm_pass'];

   if(!empty($old_pass)){
      if(!password_verify($old_pass, $fetch_profile['password'])){
         $message[] = 'old password not matched!';
      }elseif($new_pass != $confirm_pass){
         $message[] = 'confirm password not matched!';
      }elseif(!empty($new_pass)){
         $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
         $update_pass_query = $conn->prepare("UPDATE `admin` SET password = ? WHERE id = ?");
         $update_pass_query->execute([$hashed_new_pass, $admin_id]);
         $message[] = 'password updated successfully!';
      }
   }
   
   
   $select_profile->execute([$admin_id]);
   $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Profile - FreshMart Admin</title>

 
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

      .profile-container {
         background: var(--white);
         padding: 40px;
         border-radius: 12px;
         box-shadow: var(--shadow-sm);
         border: 1px solid #eee;
         position: relative;
         overflow: hidden;
      }
      
      .profile-container::before {
          content: '';
          position: absolute;
          top: 0; left: 0; width: 100%; height: 4px;
          background: var(--brand-blue);
      }

      .profile-img {
         width: 150px;
         height: 150px;
         border-radius: 50%;
         object-fit: cover;
         margin: 0 auto 25px;
         display: block;
         border: 4px solid #f9f9f9;
         box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      }

      .form-grid {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 20px;
         margin-bottom: 20px;
      }
      
      .form-full {
          grid-column: 1 / -1;
      }

      .input-group {
         margin-bottom: 15px;
      }
      
      .input-group h3 {
          font-size: 1.6rem;
          color: var(--dark);
          margin-bottom: 15px;
          padding-bottom: 5px;
          border-bottom: 1px solid #eee;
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
      
      .btn-logout {
         flex: 1;
         background: #ffebee;
         color: #c62828;
         padding: 12px;
         border-radius: 6px;
         font-size: 1.4rem;
         font-weight: 600;
         text-align: center;
         cursor: pointer;
         text-transform: uppercase;
         border: 1px solid #ffcdd2;
      }
      
      .btn-logout:hover {
          background: #c62828;
         color: white;
         border-color: #c62828;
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
         text-align: center;
         cursor: pointer;
         text-transform: uppercase;
      }
      
      .btn-back:hover {
          background: #ddd;
      }

      @media (max-width: 650px) {
         .form-grid { grid-template-columns: 1fr; }
         .actions { flex-direction: column; }
      }
   </style>

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="update-profile">

   <div class="section-header">
      <h1><i class="fas fa-id-card"></i> Your Profile</h1>
   </div>

   <div class="profile-container">

      <form action="" method="POST" enctype="multipart/form-data">
         
         <?php if(isset($fetch_profile['image']) && $fetch_profile['image'] != ''): ?>
            <img src="/grocery_store/uploaded_img/<?= htmlspecialchars($fetch_profile['image']); ?>" class="profile-img" alt="">
         <?php else: ?>
             <img src="/grocery_store/images/user-icon.png" class="profile-img" alt="">
         <?php endif; ?>
         
         <div class="form-grid">
             
             <!-- Basic Info -->
             <div class="form-full">
                 <div class="input-group">
                    <h3>Basic Information</h3>
                 </div>
             </div>

             <div class="input-group">
                <label>Username</label>
                <input type="text" name="name" value="<?= htmlspecialchars($fetch_profile['name'] ?? ''); ?>" class="input-field" placeholder="username">
             </div>
             
             <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($fetch_profile['email'] ?? ''); ?>" class="input-field" placeholder="email">
             </div>

             <div class="input-group form-full">
                <label>Update Profile Picture</label>
                <input type="file" name="image" class="input-field" accept="image/jpg, image/jpeg, image/png">
                <input type="hidden" name="old_image" value="<?= htmlspecialchars($fetch_profile['image'] ?? ''); ?>">
             </div>
             
             <!-- Password Change -->
             <div class="form-full">
                 <div class="input-group">
                    <h3>Change Password (Optional)</h3>
                 </div>
             </div>

             <div class="input-group form-full">
                <label>Old Password</label>
                <input type="password" name="old_pass" class="input-field" placeholder="enter old password">
             </div>
             
             <div class="input-group">
                <label>New Password</label>
                <input type="password" name="new_pass" class="input-field" placeholder="enter new password">
             </div>
             
             <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_pass" class="input-field" placeholder="confirm new password">
             </div>

         </div>
         
         <div class="actions">
            <input type="submit" class="btn-update" value="Update Profile" name="update_profile">
            <a href="index.php?page=admin" class="btn-back">Go Back</a>
            <a href="index.php?page=logout" class="btn-logout" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
         </div>
         
      </form>
   </div>

</section>

<script src="js/script.js"></script>

</body>
</html>