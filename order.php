<?php
include 'connection.php';

session_start();
if(isset($_POST['submit']))
{
  
    $uid=$_SESSION['user_id'];  
    $pid=$_SESSION['p_id'];

    echo $uid; 
    $select_cart="select * from cart where user_id='$uid'";
    $run_cart=mysqli_query($conn,$select_cart);

    while($row_cart=mysqli_fetch_array($run_cart))
    {
        $pid=$row_cart['p_id'];
        $uid=$row_cart['user_id'];
        $cart_name=$row_cart['cart_name'];
        $cart_quntity=$row_cart['cart_quantity'];

        $payment_type="COD";
        $total=$row_cart['cart_price']*$row_cart['cart_quantity'];
        $status="PENDING";

        $order_insert=mysqli_query($conn,"insert into `order_info` (p_id,user_id,order_name,order_price,order_quantity,payment_method,status) values 
        ('$pid','$uid','$cart_name','$total','$cart_quntity','$payment_type','$status')");

        $deletequery=mysqli_query($conn,"delete from `cart` where user_id=$uid");
    }
    header('location:my_order.php');

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success</title>
    <link rel="stylesheet" href="css/con-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"/>
</head>
<body>
    <form method="POST">
    <div class="container">
        <i class="fa-regular fa-circle-check"></i>
        <div class="message">
            
            <h1>Order Successfully Added!</h1>
            <p>Your order has been placed successfully. Thank you for shopping with us!</p><br>
            <button type="submit" name="submit" class="btn">OK</button>
        </div>
    </div>
    </form>
</body>
</html>
