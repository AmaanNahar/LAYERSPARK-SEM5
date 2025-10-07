<?php

include 'connection.php';
session_start();

if(isset($_POST['submit'])){

   $email = $_POST['user_email'];
   $pass = $_POST['user_pass'];

   $select = mysqli_query($conn, "SELECT * FROM `user` WHERE user_email = '$email' AND user_pass = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      $_SESSION['user_id'] = $row['user_id'];
      header('location:index.php');
   }else{
      $message[] = 'incorrect email or password!';
   }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/login-style.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg22">

<div class="form-container">

   <form action="" method="post" enctype="multipart/form-data">
   <a href="index.php"><i class="fa-solid fa-x"></i></a>
      <h3>login now</h3>
      <?php
      if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }
      ?>
      <input type="email" name="user_email" placeholder="Enter email" class="box" required>
      <input type="password" name="user_pass" placeholder="Enter password" class="box" required>
      <br><a href="register.php" style="font-size:15px; color:red;">Forgot password?</a></p>
      <input type="submit" name="submit" value="login now" class="btn">
      <p>don't have an account? <a href="register.php">regiser now</a></p>
   </form>

</div>
</body>
</html>