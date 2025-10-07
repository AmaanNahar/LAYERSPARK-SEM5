<?php
require('top.inc.php');

if(isset($_GET['type']) && $_GET['type']!=''){
	$type=get_safe_value($con,$_GET['type']);
	if($type=='status'){
		$operation=get_safe_value($con,$_GET['operation']);
		$id=get_safe_value($con,$_GET['p_id']);
		if($operation=='active'){
			$status='PENDING';
		}else{
			$status='CONFIRM';
		}
		$update_status_sql="update order_info set status='$status' where p_id='$id'";
		mysqli_query($con,$update_status_sql);
	}
}

$sql="select * from order_info order by user_id desc";
$res=mysqli_query($con,$sql);
?>
<div class="content pb-0">
	<div class="orders">
	   <div class="row">
		  <div class="col-xl-12">
			 <div class="card">
				<div class="card-body">
				   <h4 class="box-title">Orders </h4>
				</div>
				<div class="card-body--">
				   <div class="table-stats order-table ov-h">
					  <table class="table ">
						 <thead>
							<tr>
							
							   <th>ORDER ID</th>
							   <th>PRODUCT ID</th>
							   <th>USER ID</th>
							   <th>PRODUCT NAME</th>
							   <th>ORDER PRICE</th>
							   <th>OREDR QUANTITY</th>
                               <th>PAYMENT METHOD</th>
                               <th></th>
							   <th></th>
							</tr>
						 </thead>
						 <tbody>
							<?php 
							$i=1;
							while($row=mysqli_fetch_assoc($res)){?>
							<tr>
							   
							   <td><?php echo $row['order_id']?></td>
							   <td><?php echo $row['p_id']?></td>
							   <td><?php echo $row['user_id']?></td>
							   <td><?php echo $row['order_name']?></td>
							   <td><?php echo $row['order_price']?></td>
                               <td><?php echo $row['order_quantity']?></td>
                               <td><?php echo $row['payment_method']?></td>
							   <td>
								<?php
								if($row['status']=='PENDING'){
									echo "<span class='badge badge-complete'><a href='?type=status&operation=deactive&p_id=".$row['p_id']."'>Confirm</a></span>&nbsp;";
								}else{
									
								}
								echo "<span class='badge badge-delete'><a href='?type=delete&id=".$row['user_id']."'>Delete</a></span>";
								?>
							   </td>
							</tr>
							<?php } ?>
						 </tbody>
					  </table>
				   </div>
				</div>
			 </div>
		  </div>
	   </div>
	</div>
</div>
<?php
require('footer.inc.php');
?>