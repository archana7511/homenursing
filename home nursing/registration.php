<?php
include ("db.php");
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Dr. selina</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Favicons -->
        <link href="img/favicon.ico" rel="icon">
        <link href="img/apple-touch-icon.png" rel="apple-touch-icon">

        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600|Nunito:600,700,800,900" rel="stylesheet"> 

        <!-- Bootstrap CSS File -->
        <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

        <!-- Libraries CSS Files -->
        <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
        <link href="vendor/animate/animate.min.css" rel="stylesheet">
        <link href="vendor/ionicons/css/ionicons.min.css" rel="stylesheet">
        <link href="vendor/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

        <!-- Main Stylesheet File -->
        <link href="css/hover-style.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>
       <?php include 'header.php';
        ?>

        <main id="main">

            <!-- About Section Start-->
            <section id="about">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-9 col-md-6">
                           <form action="#" method="post">
                <div class="mb-3">
                    <label for="name" class="form-label">Your Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Your Name" required>
                </div>

                <div class="mb-3">
                    <label for="ema" class="form-label">Your Email</label>
                    <input type="email" class="form-control" id="ema" name="ema" placeholder="Your Email" required>
                </div>

                <div class="mb-3">
                    <label for="addr" class="form-label">Your Address</label>
                    <input type="text" class="form-control" id="addr" name="address" placeholder="Your Address" required>
                </div>

                <div class="mb-3">
                    <label for="pin" class="form-label">Your PIN</label>
                    <input type="number" class="form-control" id="pin" name="pin" placeholder="Your PIN" required>
                </div>

                        <div class="mb-3">
                    <label for="pin" class="form-label">mobile</label>
                    <input type="number" class="form-control" id="ph" name="mob" placeholder="Your phone" required>
                </div>

                       <div class="mb-3">
                    <label for="pin" class="form-label">password</label>
                    <input type="password" class="form-control" id="ph" name="pswd" placeholder="Your password" required>
                </div>
                <div class="text-center">
                    <button type="submit"  name="s1" class="btn btn-primary px-5">Register</button>
                </div>
            </form>
<?php
if(isset($_POST['s1']))
{
$name=$_POST['name'];
$address=$_POST['address'];
$pin=$_POST['pin'];
$email=$_POST['ema'];
$mobile=$_POST['mob'];
$password=$_POST['pswd'];
$sql= mysqli_query($con,"insert into registration(Name,Address,Pin,Email,Mobile,Password,status) values('$name','$address','$pin','$email','$mobile','$password','pending')");
echo "<script>alert('Successfully saved your details...');</script>";
}

?>
                        </div>

                        
                    </div>
                    
                   
                </div>
            </section>
            <!-- About Section End-->
            
          
      <?php 
      include 'footer.php';
      ?>
        <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
        <!-- Uncomment below i you want to use a preloader -->
        <!-- <div id="preloader"></div> -->

        <!-- JavaScript Libraries -->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/jquery/jquery-migrate.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="vendor/easing/easing.min.js"></script>
        <script src="vendor/stickyjs/sticky.js"></script>
        <script src="vendor/superfish/hoverIntent.js"></script>
        <script src="vendor/superfish/superfish.min.js"></script>
        <script src="vendor/owlcarousel/owl.carousel.min.js"></script>
        <script src="vendor/touchSwipe/jquery.touchSwipe.min.js"></script>

        <!-- Main Javascript File -->
        <script src="js/main.js"></script>

    </body>
</html>
