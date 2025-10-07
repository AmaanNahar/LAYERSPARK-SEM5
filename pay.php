<?php
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">

         
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Form - Sagar Developer</title>
    <link rel="stylesheet" href="css/checkout.css">
    <link rel="stylesheet" href="http://maxcdn.bootstrapcdn.com/font-awesome/4.2.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

   
</head>

<body>
    <br><br><div class="wrapper">
       <br><br><h2> Payment Methods </h2>
        <form id="formpayment" method="POST" enctype="multipart/form-data">
        <a href="checkout.php"><i class="fa-solid fa-x"></i></a>

 <div class="input_group">
                <div class="input_box">
                    <br><h4> Select Payment Methods :</h4><br>
                    <input type="radio" name="radio" class="radio" id="bc1"  value="bc1"checked>
                    <label for="bc1"><a><span></i>Credit Card</a></span></label>
                    <input type="radio" name="radio" class="radio" id="bc2" value="bc2">
                    <label for="bc2"><span><a></i>Cash on Dlivery</a></span></label> 
                    
                </div>
            </div>
            <div class="input_group">
                <div class="input_box">
                    <button type="submit"  id="method_btn" name="method_btn">Procces To Pay</button>
                </div>
            </div>
</form>
    <script>
    
let Paymentbtn = document.querySelector("#method_btn");
document.querySelector("#formpayment").addEventListener("submit",(e)=>{
    e.preventDefault();
    const formData=new FormData(e.target);
    let choice = Object.fromEntries(formData);
    switch(choice.radio){
        case "bc1":{
               window.location.href="credit.php"
                break;
        }
        
        case "bc2":{
             window.location.href="order.php"
                break;
        }
    

             default:{
                alert("iam joker");
                break;
        }
    }


});
</script>
</body>
</htmml>