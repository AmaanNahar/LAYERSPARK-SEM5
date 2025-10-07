<?php

include 'connection.php';

if(isset($_POST['method_btn'])){

    session_start();
    $uid=$_SESSION['user_id'];
   $name = $_POST['address_name'];
   $email = $_POST['address_email'];
   $address = $_POST['address'];
   $state = $_POST['state'];
   $city = $_POST['city'];
   $pin = $_POST['pincode'];
   
   $select = mysqli_query($conn, "SELECT * FROM `address` WHERE address_name = '$name' AND address_email = '$email'") or  die('query failed');

   if(mysqli_num_rows($select) > 0){
      $message[] = ' already exist'; 
      header('location:pay.php');
      }else{
         $insert = mysqli_query($conn, "INSERT INTO `address`(user_id,address_name, address_email,address,state,city,pincode) VALUES($uid,'$name', '$email', '$address','$state','$city','$pin')") or die('query failed');
         header('location:pay.php');
      }
      }
   

?>
<!DOCTYPE html>
<html lang="en">

         
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/checkout.css">
    <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
   
</head>

<body>
   <br><br> <div class="wrapper">
       <br><br><h2>Billing Details </h2>
       

        <form id="formpayment" method="POST" cenctype="multipart/form-data">
        <a href="cart.php"><i class="fa-solid fa-x"></i></a>
        
            <!-- Account Information Start -->
            <br> <h4>Address :</h4>
            <div class="input_group">
                <div class="input_box">
                    <input type="text"  name="address_name" placeholder=" Enter Full Name" required class="name" pattern="^[a-zA-Z ]+$" style="font-weight:bold" >
                    <i class="fa fa-user icon"></i>
                </div>
                
            </div>
            <div class="input_group">
                <div class="input_box">
                    <input type="email" name="address_email"  placeholder=" Enter Email Address" required class="name" style="font-weight:bold" pattern="^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9]+(\.[a-z]{2,4})$">
                    <i class="fa fa-envelope icon"></i>
                </div>
            </div>
            <div class="input_group">
                <div class="input_box">
                    <input type="textarea" name="address" placeholder=" Enter Address" required class="name"style="font-weight:bold" >
                    <i class="fa fa-map-marker icon" aria-hidden="true"></i>
                </div>
            </div>
            <div class="input_group">
                <div class="input_box">
                    <input type="text" name="state" placeholder=" Enter State" required class="name" pattern="^[a-zA-Z ]+$" style="font-weight:bold" >
                    <i class="fa fa-institution icon"></i>
            </div>
                <div class="input_box">
                    <input type="text"name="city"  placeholder=" Enter City" required class="name" pattern="^[a-zA-Z ]+$" style="font-weight:bold" >
                    <i class="fa fa-institution icon"></i>
                </div>
            </div>
            <div class="input_group">
                <div class="input_box">
                    <input type="number" name="pincode" placeholder=" Enter Pin Code" style="font-weight:bold" required class="name"  oninput="this.value=this.value.slice(0,6);">
                    <i class="fa fa-map-marker icon"></i>
                </div>
            </div><br> 
            <!-- Account Information End -->


            <!--Payment Details Start-->
        
            <!--Payment Details End-->

            <div class="input_group">
                <div class="input_box">
                    <button type="submit"  id="method_btn" name="method_btn">Procces To Pay</button>
                </div>
            </div>

        </form>
    </div>
</body>
</html>
