<?php

include 'connection.php';
session_start();
$user_id = $_SESSION['user_id'];

if(isset($_POST['update_profile'])){

   $update_name =  $_POST['update_name'];
   $update_email =  $_POST['update_email'];
   $update_mno =  $_POST['update_mno'];
 
   $old_pass = $_POST['old_pass'];
   $update_pass = $_POST['update_pass'];
   $new_pass = $_POST['new_pass'];
   $confirm_pass = $_POST['confirm_pass'];

   if(!empty($update_pass) || !empty($new_pass) || !empty($confirm_pass)){
      if($update_pass != $old_pass){
         $message[] = 'old password not matched!';
      }
      elseif($new_pass != $confirm_pass){
         $message[] = 'confirm password not matched!';
      }
      else{
         mysqli_query($conn, "UPDATE `user` SET user_pass = '$confirm_pass',user_name = '$update_name', user_email = '$update_email' , user_mno ='$update_mno' WHERE user_id = '$user_id'") or die('query failed');
         $message[] = ' updated successfully!';
      }
        
   }

   if(!$new_pass){
    mysqli_query($conn, "UPDATE `user` SET user_name = '$update_name', user_email = '$update_email' , user_mno ='$update_mno' WHERE user_id = '$user_id'") or die('query failed');
    $message[] = ' updated successfully!';
   }
   else{
     echo"";
   }
  
   
   

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>update profile</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/login-style.css">

</head>
<body style="background-color:#fff;">
   <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <title>
    LAYER SPARK 
  </title>

  <!-- slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body>
<div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
      <nav class="navbar navbar-expand-lg custom_nav-container ">
        <a class="navbar-brand">
          <span>
            LAYER SPARK
          </span>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class=""></span>
        </button>

        <div class="collapse navbar-collapse innerpage_navbar" id="navbarSupportedContent">
          <ul class="navbar-nav  ">
            <li class="nav-item ">
              <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="brand.php">
                Skins
              </a>
            </li>
            <!--<li class="nav-item">
              <a class="nav-link" href="why.html">
                Why Us
              </a>
            </li>-->
            <li class="nav-item">
              <a class="nav-link" href="contact.php">Contact Us</a>
            </li>
          </ul>
          <div class="user_option">
          <?php
  if(isset($_SESSION['user_id'])){
  ?>
  <a href="profile.php">
  <i class="fa fa-user" aria-hidden="true"></i>
  <span>
    PROFILE
  </span>
</a>
<?php
}
else{
  ?>  
  <a href="login.php">
  <i class="fa fa-user" aria-hidden="true"></i>
  <span>
    LOGIN
  </span>
</a>
<?php
}
?>
            <a href="cart.php">
              <i class="fa fa-shopping-bag" aria-hidden="true"></i>
                 <span>
                  CART
</span>
              
            </a>
            <a href="my_order.php">
              <i class="fa-solid fa-box" aria-hidden="true"></i>
                 <span>
                  ORDERS
</span>
              
            </a>
            </form>
          </div>
        </div>
      </nav>
    </header>
<div class="update-profile">

   <?php
      $select = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select) > 0){
         $fetch = mysqli_fetch_assoc($select);
      }
   ?>

   <form action="" method="post" enctype="multipart/form-data">
    <?php
    if(isset($message)){
      foreach($message as $message){
     echo '<div class="message">'.$message.'</div>';
     }
    }
    ?>
      <div class="flex">
         <div class="inputBox">
            <span>username :</span>
            <input type="text" name="update_name" value="<?php echo $fetch['user_name']; ?>" class="box">
            <span>your email :</span>
            <input type="email" name="update_email" value="<?php echo $fetch['user_email']; ?>" class="box">
            <span>update your mobile no:</span>
            <input type="text" class="box"  pattern="[0-9]{10}" name="update_mno" value="<?php echo $fetch['user_mno']; ?>">
         </div>
         <div class="inputBox">
            <input type="hidden" name="old_pass">
            <span>old password :</span>
            <input type="password" name="update_pass" placeholder="enter previous password" class="box">
            <span>new password :</span>
            <input type="password" name="new_pass" placeholder="enter new password" class="box">
            <span>confirm password :</span>
            <input type="password" name="confirm_pass" placeholder="confirm new password" class="box">
         </div>
      </div>
      <input type="submit" value="Update profile" name="update_profile" class="btn2">
      <a href="profile.php" class="delete-btn">Go back</a>
   </form>

</div>

</body>
</html>