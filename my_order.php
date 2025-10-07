<?php

include 'connection.php';
session_start();


if(isset($_SESSION['user_id']))
{

   $user_id=$_SESSION['user_id'];
}
else{
      header('location:login.php');
}
if(isset($_GET['remove'])){
    $remove_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM `order_info` WHERE order_id = '$remove_id'") or die('query failed');
    header('location:my_order.php');
 }
?>

<!DOCTYPE html>
<html>

<head>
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
  <link href="css/cart-style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
</head>

<body style="background:white;">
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
              <i class="fa fa-shopping-bag" aria-hidden="true">
                 <span>
                  CART
</span>
              </i>
            </a>
            <a href="cart.php">
              <i class="fa-solid fa-box" aria-hidden="true">
                 <span>
                  ORDERS
</span>
              </i>
            </a>
            </form>
          </div>
        </div>
      </nav>
    </header>
   <br><br>


<div class="container">


<div class="shopping-cart">

   <h1 class="heading"> your orders</h1><br>
   <table>
      <thead>
         <th>NO</th>
         <th>Product name</th>
         <th>order quantity</th>
         <th>Total price</th>
         <th>payment method</th>
         <th>date</th>
         <th>order status</th>
         <th>action</th>
      </thead>
      <tbody>
      <?php
         $cart_query = mysqli_query($conn, "SELECT * FROM `order_info` WHERE user_id = '$user_id'") or die('query failed');
         $grand_total = 0;
         if(mysqli_num_rows($cart_query) > 0){
            while($fetch_cart = mysqli_fetch_assoc($cart_query)){
      ?>
         <tr>
         <td><?php echo $fetch_cart['order_id']; ?></td>
            <td><?php echo $fetch_cart['order_name']; ?></td>
            <td><?php echo $fetch_cart['order_quantity']; ?></td>
            <td>₹ <?php echo $fetch_cart['order_price']; ?>/-</td>
            <td><?php echo $fetch_cart['payment_method']; ?></td>
            <td><?php echo $fetch_cart['order_date']; ?></td>
            <td><?php echo $fetch_cart['status']; ?></td>
            <td><a href="my_order.php?remove=<?php echo $fetch_cart['order_id']; ?>" class="delete-btn" onclick="return confirm('ARE YOU SURE?');">cancle</a></td>  
         
      <?php
         
            }
         }else{
            echo '<tr><td style="padding:20px; text-transform:capitalize; text-align:center;" colspan="6">no order</td></tr>';
         }
      ?>
      <td></td>    
      <tr class="table-bottom">
         <td colspan="4"></td>
         <td></td>
         <td></td>
         <td><a></a></td>
         <td><a></a></td>
         <td><a></a></td>
      </tr>
   </tbody>
   </table>

</body>
</html>