<?php
    include 'connection.php';
    include 'top.inc.php';
    ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    
</head>

<body>
    <div class="container">
        </div>
        <div class="content">
            <div class="main">
                <div class="cards">
                    
                    <a href="" style="color: white;"><div class="card" style="background: #d02f47;">
                        <div class="box">
                            <?php $sql = "SELECT COUNT(*) as total_pro FROM product"; 
                                  $result = $con->query($sql); 
                                  if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                            ?>
                            <h1><?php echo $row["total_pro"]; ?></h1>
                            <?php
                               } else {
                            ?>
                            <h1>0</h1>
                            <?php
                                }
                            ?>
                            <h3>PRODUCTS</h3>
                        </div>
                        <div class="icon-case">
                        <i class="fa-solid fa-mobile"></i>

                        </div>
                    </div></a>
                    <a href="" style="color: white;"><div class="card" style="background: #efc050;">
                        <div class="box">
                        <?php $sql = "SELECT COUNT(*) as total_order FROM order_info"; 
                                  $result = $con->query($sql); 
                                  if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                            ?>
                            <h1><?php echo $row["total_order"]; ?></h1>
                            <?php
                               } else {
                            ?>
                            <h1>0</h1>
                            <?php
                                }
                            ?>
                            <h3>ORDERS</h3>     
                        </div>
                        <div class="icon-case">
                            <i class="fa-solid fa-box"></i>
                        </div>
                    </div></a>
                    <a href="" style="color: white;"><div class="card" style="background: #28a745;">
                        <div class="box">
                        <?php $sql = "SELECT SUM(order_price) as total_payment FROM order_info"; 
                                  $result = $con->query($sql); 
                                  if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                            ?>
                            <h1><?php echo $row["total_payment"]; ?></h1>
                            <?php
                               } else {
                            ?>
                            <h1>0</h1>
                            <?php
                               }
                            ?>
                            <h3>REVENUE</h3>
                        </div>
                        <div class="icon-case">
                        <i class="fa-solid fa-money-bill"></i>
                        </div>
                    </div></a>
                    <a href="" style="color: white;"><div class="card" style="background: #ab8154;">
                        <div class="box">
                            <?php $sql = "SELECT COUNT(*) as total_users FROM user"; 
                                  $result = $con->query($sql); 
                                  if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                            ?>
                            <h1><?php echo $row["total_users"]; ?></h1>
                            <?php
                               } else {
                            ?>
                            <h1>0</h1>
                            <?php
                                }
                            ?>
                            <h3>Users</h3>
                        </div>
                        <div class="icon-case">
                            <i class="fa fa-users "></i>
                        </div>
                    </div></a>
                </div>
            </div>
        </div>
    </div>
<?php
require 'footer.inc.php';
?>
