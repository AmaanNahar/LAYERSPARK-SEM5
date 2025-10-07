<?php

include 'connection.php';
session_start();

if(isset($_POST['submit'])){

   $name = $_POST['user_name'];
   $pass = $_POST['user_pass'];

   $select = mysqli_query($conn, "SELECT * FROM `user` WHERE user_name = '$name' AND user_pass = '$pass'") or die('query failed');

   if(mysqli_num_rows($select) > 0){
      $row = mysqli_fetch_assoc($select);
      $_SESSION['user_name'] = $row['user_name'];
      $_SESSION['user_pass'] = $row['user_pass'];
      header('location:index1.php');
   }else{
      $message[] = 'incorrect details!!';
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
   <link rel="stylesheet" href="/project/css/login-style.css">

</head>
<body class="bg22">

<div class="form-container">

   <form action="" method="post">
      <h3>Admin Login</h3>
      <?php
      if(isset($message)){
         foreach($message as $message){
            echo '<div class="message">'.$message.'</div>';
         }
      }

      
      ?>
      <input type="text" name="user_name" placeholder="Enter name" class="box" required>
      <input type="password" name="user_pass" placeholder="Enter password" class="box" required>
      <input type="submit" name="submit" value="login now" class="btn">
   </form>

</div>

</body>
</html>