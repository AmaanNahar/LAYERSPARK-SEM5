<?php
require('top.inc.php');


if(isset($_GET['type']) && $_GET['type']!=''){
	$type=get_safe_value($con,$_GET['type']);
	if($type=='delete'){
		$id=get_safe_value($con,$_GET['p_id']);
		$delete_sql=mysqli_query($con,"delete from product where p_id='$id'");
	}
}

$sql="select product.*,categories.categories from product,categories where product.categories_id=categories.id order by product.p_id desc";
$res=mysqli_query($con,$sql);
?>
<div class="content pb-0">
	<div class="orders">
	   <div class="row">
		  <div class="col-xl-12">
			 <div class="card">
				<div class="card-body">
				   <h4 class="box-title">Products </h4><br>
					<form id="form3"  action="manage_product.php">
						<input type="submit" name="btn1" value="ADD PRODUCT">
					</form><br>
				<div class="card-body--">
				   <div class="table-stats order-table ov-h">
					  <table class="table ">
						 <thead>
							<tr>
							   <th class="serial">#</th>
							   <th>ID</th>
							   <th>Categories</th>
							   <th>Name</th>
							   <th>Image</th>	
							   <th>Skin Name</th>
							   <th>Price</th>
							   <th>Qty</th>
							   <th></th>
							</tr>
						 </thead>
						 <tbody>
							<?php 
							$i=1;
							while($row=mysqli_fetch_assoc($res)){?>
							<tr>
							   <td class="serial"><?php echo $i?></td>
							   <td><?php echo $row['p_id']?></td>
							   <td><?php echo $row['categories']?></td>
							   <td><?php echo $row['p_name']?></td>
							   <td><img src="product/<?php echo $row['p_image']; ?>"></td>
							   <td><?php echo $row['p_sname']?></td>
							   <td><?php echo $row['p_price']?></td>
							   <td><?php echo $row['p_qty']?></td>
							   <td>
							   <?php
								echo "<span class='badge badge-edit'><a href='manage_product.php?id=".$row['p_id']."'>Edit</a></span>&nbsp;";
								
								echo "<span class='badge badge-delete'><a href='?type=delete&p_id=".$row['p_id']."'>Delete</a></span>";
								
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