<?php
require 'admin/connection1.php';
require 'admin/functions.php';
$res=mysqli_query($con,"SELECT * FROM `product` WHERE categories_id = 3");
if(isset($_SESSION['user_id']))
{

   $uid=$_SESSION['user_id'];
}
else{
   $uid=0;
}
if(isset($_POST['add_to_cart'])){

  $product_id=$_POST['product_id']; 
  $product_name=$_POST['product_name']; 
  $product_price=$_POST['product_price'];
  $product_image=$_POST['product_image'];
  $product_quantity=1;

  $select_cart = mysqli_query($con, "SELECT * FROM `cart` WHERE cart_name = '$product_name' AND user_id = '$uid'") or die('query failed');
     
  
    $ceck=mysqli_query($con,"select * from user where user_id='$uid'");
    $d=mysqli_fetch_assoc($ceck);
    if($d==false)
    {
      header('location:login.php');
    }
    if($d==true){
  if(mysqli_num_rows($select_cart) > 0){
    $message = 'product already added to cart!';?>
    <script>alert('product already added!!');</script>
<?php
 }else{
        
    mysqli_query($con, "INSERT INTO `cart`(p_id,user_id, cart_name, cart_price, cart_image, cart_quantity) VALUES('$product_id','$uid', '$product_name', '$product_price', '$product_image', '$product_quantity')") or die('query failed');
    $message = 'product added to cart!';?>
    <script>alert('product successfully added!!');</script>
    <?php
 }
}
}



?>


<!DOCTYPE html>
<html>

<head>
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
            <a href="cart.php">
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
    </header>
    <!-- end header section -->

  </div>
  <!-- end hero area -->

  <!-- shop section -->

  <section class="shop_section layout_padding">
  
    <div class="container">
    
      <div class="heading_container heading_center">
        <h2>
          sumsung SKINS
        </h2>
      </div><br><br>
     
      
      <div class="row">
      <?php
            
           
              while($row=mysqli_fetch_assoc($res)){
            ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
        
        
          <div class="box">
          
            <a href="">
           
              <div class="img-box">
                <img src="images/<?php echo $row['p_image']?>"/>
               
              </div>
              <div class="detail-box">
                <h6>
                <?php echo $row['p_name']?><br><br><br>
                (<?php echo $row['p_sname'];?>)
                </h6>
                <h6>
                  
                  <span>
                  ₹<?php echo $row['p_price']?>\-
                  </span>
                </h6>
              </div>
              <form action="" method="post" id="cart">
                <input type="hidden" name="product_id" value="<?php echo $row['p_id'];?>">
                <input type="hidden" name="product_name" value="<?php echo $row['p_name'];?>">
                <input type="hidden" name="product_price"value="<?php echo $row['p_price'];?>">
                <input type="hidden" name="product_image" value="<?php echo $row['p_image'];?>">
                <input type="hidden" name="product_quantity">
                <input type="submit" class="add_card" value="Add to card" name="add_to_cart">
              </form>
            </a>
           
          </div>
        
        </div>
        <?php } ?>
       
</div>

</div>

</section>
<br><br><br><br><br><br>

  <!-- end shop section -->

  <!-- info section -->
  <section class="info_section  layout_padding2-top">
    <div class="social_container">
      <div class="social_box">
        <a href="">
          <i class="fa fa-facebook" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-twitter" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-instagram" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-youtube" aria-hidden="true"></i>
        </a>
      </div>
    </div>
    <div class="info_container ">
      <div class="container">
        <div class="row">
          <div class="col-md-6 col-lg-3">
            <h6>
              ABOUT US
            </h6>
            <p>
              At Layer Spark, we are dedicated to delivering exceptional
               products and services that exceed expectations. With a passion for innovation
                and a commitment to quality, our team strives to provide solutions that 
                enhance your experience. 
            </p>
          </div>
          <div class="col-md-6 col-lg-3">
            <h6>
              NEED HELP
            </h6>
            <p>
              Welcome to the Layer Spark Help Center! We’re here to assist you with any questions or 
              issues you may have. Browse our FAQs for quick answers, or contact us directly for personalized 
              support.
            </p>
          </div>
          <div class="col-md-6 col-lg-3">
            <h6>
              CONTACT US
            </h6>
            <div class="info_link-box">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>  Library road AMRELI  </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>+91 6354200557</span>
              </a>
              <a href="">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span>  layerspark@gmail.com</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
     <br><br>

  </section>


  <!-- end info section -->


  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <script src="js/custom.js"></script>

</body>

</html>