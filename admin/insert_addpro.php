<?php
    include 'connection.inc.php';
  if(isset($_POST['submit']))
  {
    $se=$_POST['categories_id'];
    $name=$_POST['p_name'];
    $mrp=$_POST['p_mrp'];
    $price=$_POST['p_price'];
    
            $target_dir="data/";
			$filename=$_FILES['file'] ['name'];
			$tmp_filename=$_FILES['file'] ['tmp_name'];

            $i="insert into values('?','$se','$name','$mrp','$price','abc')";
            $q=mysqli_query($con,$i);
            if($q)
            {
                echo "okk";
            }else{
                echo "no";
            }

    
    // echo $se;
    // echo $name;
    // echo $mrp;
    // echo $price;


  }
  
?>