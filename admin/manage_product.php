<?php
require('top.inc.php');
$categories_id='';
$name='';
$mrp='';
$price='';
$qty='';
$image='';

$msg='';
$image_required='required';
if(isset($_GET['id']) && $_GET['id']!=''){
	$image_required='';
	$id=get_safe_value($con,$_GET['p_id']);
	$res=mysqli_query($con,"select * from product where p_id='$id'");
	$check=mysqli_num_rows($res);
	if($check>0){
		$row=mysqli_fetch_assoc($res);
		$categories_id=$row['categories_id'];
		$name=$row['p_name'];
		$mrp=$row['p_sname'];
		$price=$row['p_price'];
		$qty=$row['p_qty'];
		$image=$row['p_image'];
		
	}else{
		header('location:product.php');
		die();
	}
}

if(isset($_POST['submit'])){
	$categories_id=get_safe_value($con,$_POST['categories_id']);
	$name=get_safe_value($con,$_POST['p_name']);
	$mrp=get_safe_value($con,$_POST['p_sname']);
	$price=get_safe_value($con,$_POST['p_price']);
	$qty=get_safe_value($con,$_POST['p_qty']);
	
	
	$res=mysqli_query($con,"select * from product where p_name='$name'");
	$check=mysqli_num_rows($res);
	if($check>0){
		if(isset($_GET['id']) && $_GET['id']!=''){
			$getData=mysqli_fetch_assoc($res);
			if($id==$getData['p_id']){
			
			}else{
				$msg="Product already exist";
			}
		}else{
			$msg="Product already exist";
		}
	}
	
	if($msg==''){
		if(isset($_GET['id']) && $_GET['id']!=''){
			if($_FILES['p_image']['name']!=''){
				$image=$_FILES['p_image']['name'];
				move_uploaded_file($_FILES['p_image']['tmp_name'],PRODUCT_IMAGE_SERVER_PATH.$image);
				$update_sql="update product set categories_id='$categories_id',p_name='$name',p_mrp='$mrp',p_price='$price',p_qty='$qty',p_image='$image' where p_id='$id'";
			}else{
				$update_sql="update product set categories_id='$categories_id',p_name='$name',p_mrp='$mrp',p_price='$price',p_qty='$qty' where p_id='$id'";
			}
			mysqli_query($con,$update_sql);
		}else{
			$image=$_FILES['p_image']['name'];
			mysqli_query($con,"insert into product(categories_id,p_name,p_sname,p_price,p_qty,p_image) values('$categories_id','$name','$mrp','$price','$qty','$image')");
		}
		header('location:product.php');
		die();
	}
}
?>
<div class="content pb-0">
            <div class="animated fadeIn">
               <div class="row">
                  <div class="col-lg-12">
                     <div class="card">
                        <div class="card-header"><strong>PRODUCT 	FORM</strong></div>
						<div class="field_error" style="padding:0 20px 0;"><?php echo $msg?></div>
						
                        <form method="post" enctype="multipart/form-data">
							<div class="card-body card-block">
							   <div class="form-group">
									<label for="categories" class=" form-control-label">Categories</label>
									<select class="form-control" name="categories_id">
										<option>Select Category</option>
										<?php
										$res=mysqli_query($con,"select id,categories from categories order by categories asc");
										while($row=mysqli_fetch_assoc($res)){
											if($row['id']==$categories_id){
												echo "<option selected value=".$row['id'].">".$row['categories']."</option>";
											}else{
												echo "<option value=".$row['id'].">".$row['categories']."</option>";
											}
											
										}
										?>
									</select>
								</div>
								<div class="form-group">
									<label for="categories" class=" form-control-label">Product Name</label>
									<input type="text" name="p_name" placeholder="Enter product name" class="form-control" required value="<?php echo $name?>">
								</div>
								
								<div class="form-group">
									<label for="categories" class=" form-control-label">Skin Name</label>
									<input type="text" name="p_sname" placeholder="Enter skin name" class="form-control" required value="<?php echo $mrp?>">
								</div>
								
								<div class="form-group">
									<label for="categories" class=" form-control-label">Price</label>
									<input type="number" name="p_price" placeholder="Enter product price" class="form-control" required value="<?php echo $price?>">
								</div>
								
								<div class="form-group">
									<label for="categories" class=" form-control-label">Qty</label>
									<input type="number" min="1" name="p_qty" placeholder="Enter qty" class="form-control" required value="<?php echo $qty?>">
								</div>
								
								<div class="form-group">
									<label for="categories" class=" form-control-label">Image</label>
									<input type="file" name="p_image" class="form-control" <?php echo  $image_required?>>
								</div>
								
								<br>
								
								
							   <button id="payment-button" name="submit" type="submit" class="btn btn-lg btn-info btn-block">
							   <span id="payment-button-amount">Submit</span>
							   </button>
							  
						</form>
                     </div>
					 </div>	
                  </div>
               </div>
            </div>
         </div>
         
<?php
require('footer.inc.php');
?>