<?php
  require ('connection.php'); 
  session_start();
  $uid=$_SESSION['user_id'];

  $select = mysqli_query($conn, "SELECT * FROM `address` WHERE user_id = '$uid'") or die('query failed');
     $fetch = mysqli_fetch_assoc($select);
  

  $name_query = mysqli_query($conn, "SELECT * FROM `order_info` where user_id=$uid") or die('query failed');
  $grand_total = 0;

  $fetch_name = mysqli_fetch_assoc($name_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <link rel="stylesheet" href="css/in.css">
</head>
<body>
    <div class="invoice">
        <h1>Invoice</h1>
        <div class="invoice-details">
            <p><strong>Invoice Number:</strong>  <?php echo  $fetch['address_name']; ?></p>
            <p><strong>Date:</strong>  <?php echo  $fetch_name['order_date']; ?></p>
            <p><strong>Bill To:</strong>  <?php echo  $fetch['state']; ?></p>
            <p><strong>Address:</strong>  <?php echo  $fetch['address']; ?></p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <?php
         if(mysqli_num_rows($name_query) > 0){
            while($fetch_name = mysqli_fetch_assoc($name_query)){
      ?>
            <tbody>
                <tr>
                    <td> <?php echo $fetch_name['order_name'];?> </td>
                    <td><?php echo $fetch_name['order_quantity'];?></td>
                    <td><?php echo $fetch_name['order_price'];?></td>
                    <td><?php echo $fetch_name['order_quantity']*$fetch_name['order_price'];?></td>
                </tr>
            </tbody>
            <?php
            }
         }else{
            echo '<tr><td style="padding:20px; text-transform:capitalize;" colspan="6">no item added</td></tr>';
         }
      ?>
            
            <tfoot>
                <tr>
                <?php $sql = "SELECT SUM(order_price) as total_payment FROM order_info"; 
                                  $result = $conn->query($sql); 
                                  $tax=50;
                                  if ($result->num_rows > 0) {
                                    $row = $result->fetch_assoc();
                            ?>
                    <td colspan="3">Subtotal</td>
                    <td><?php echo $row['total_payment']?></td>
                    

                </tr>
                <tr>
                    <td colspan="3">Shiping Charge</td>
                    <td>$50</td>
                </tr>
                
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong>$<?php echo $row['total_payment']+$tax ?></strong></td>
                </tr>
                <?php
                               } else {}
                            ?>
            </tfoot>
            
        </table>
    </div>
</body>
</html>
