<?php

include 'connection.php';
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:index.php');
};

?>
<!DOCTYPE html>
<html>

<head>
<!-- Basic -->
<meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">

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
         <br><br>
         <br><br>
         
        <div class="container">
        <div class="profile">
          <img src="images/user.png">   
            <?php
         $select = mysqli_query($conn, "SELECT * FROM `user` WHERE user_id = '$user_id'") or die('query failed');
         if(mysqli_num_rows($select) > 0){
            $fetch = mysqli_fetch_assoc($select);
         }
      ?>

      <br><br><div class="h">
        <p>name : </p>
      <h4><?php echo $fetch['user_name']; ?></h4>
      <p>email :</p>
      <h4><?php echo $fetch['user_email']; ?></h4> 
      <p>mobile :</p>
      <h4><?php echo $fetch['user_mno']; ?></h4>
     </div> 
     <div class="logout1">
            <a  href="editpro.php"><span>Edit Profile</span></a>
        </div>
        <div class="logout">
            <a  href="logout.php"><span>Log out</span></a>
        </div>
        </div>
    </div>
  
    <br><br><br><br><br><br>
            
   
    <!-- info section -->
    <?php
  include "footer.php";
  ?>

</body>
</html>