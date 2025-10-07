<?php
include 'connection.php';
if(isset($_POST['submit'])){
  

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mno = $_POST ['phone'];
    $mess = $_POST['message'];
    
    $insert = mysqli_query($conn, "INSERT INTO `contact`(name, email, phone,message) VALUES('$name', '$email','$mno','$mess ')") or die('query failed');}
?>


<!DOCTYPE html>
<html>

<head>
<?php
  include "header.php";
  ?>
    <!-- end header section -->

  </div>
  <!-- end hero area -->

  <!-- contact section -->

  <section class="contact_section layout_padding">
    <div class="container px-0">
      <div class="heading_container ">
        <h2 class="">
          Contact Us
        </h2>
      </div>
    </div>
    <div class="container container-bg">
      <div class="row">
       <div class="col-lg-7 col-md-6 px-0">
          <div class="map_container">
            <div class="map-responsive">
              <img src="images/contact.png"  frameborder="0" style="border:0; width: 98%; height:100%"></img>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-5 px-0">
          <form action="#"  method="post">
           
            <div>
              <input type="text" name="name" placeholder="Name"  required>
            </div>
            <div>
              <input type="email"  name="email" placeholder="Email"  required>
            </div>
            <div>
              <input type="text" placeholder="Phone" name="phone" pattern="[0-9]{10}" required>
            </div>
            <div>
              <input type="text"  name="message" class="message-box" placeholder="Message"   required>
            </div>
            <div class="d-flex ">
              <button name="submit">
                SEND
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- end contact section -->

  <!-- info section -->

  
     <br><br>

     <?php
  include "footer.php";
  ?>

  <!-- end info section -->


  <script src="js/jquery-3.4.1.min.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <script src="js/custom.js"></script>

</body>

</html>