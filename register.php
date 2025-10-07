<?php

include 'connection.php';

if(isset($_POST['submit'])){

   $name = $_POST['user_name'];
   $email = $_POST['user_email'];
   $mno = $_POST['user_mno'];
   $pass = $_POST['user_pass'];
   
   $select = mysqli_query($conn, "SELECT * FROM `user` WHERE user_email = '$email' AND user_pass = '$pass'") or  die('query failed');

   if(mysqli_num_rows($select) > 0){
      $message[] = 'user already exist'; 
      }else{
         $insert = mysqli_query($conn, "INSERT INTO `user`(user_name, user_email, user_pass,user_mno) VALUES('$name', '$email', '$pass','$mno')") or die('query failed');
      }
         if($insert){
            $message[] = 'registered successfully!';
            header('location:login.php');
         }else{
            $message[] = 'registeration failed!';
         }
      }
   

?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>register</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/login-style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />


</head>
<body class="bg22">
   
<div class="form-container">

   <form action="" method="post" enctype="multipart/form-data">
   <a href="index.php"><i class="fa-solid fa-x"></i></a>
      <h3>register now</h3>
      <?php
      if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>
      <input type="text" name="user_name" placeholder="Enter username" class="box" required>
      <input type="email" name="user_email" placeholder="Enter email" class="box" required>
      <input type="number" name="user_mno" oninput="this.value=this.value.slice(0,10);" placeholder="Enter mobile no" class="box" required>
      <input type="password" name="user_pass" placeholder="Enter password" class="box" required>
      <input type="submit" name="submit" value="register now" class="btn">
      <p>already have an account? <a href="login.php">login now</a></p>
   </form>

</div>

</body>
</html>