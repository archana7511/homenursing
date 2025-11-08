<?php
include ("../db.php");
$email=$_SESSION['user']['Email'];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Dr. Johnson</title>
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
        <!-- Top Header Start -->
        <section class="top-header">
            <div class="container text-center">
                <div class="row">
                    <div class="col-md-12">
                        <h1><a href="index.html">Dr. Johnson</a></h1>
                        <!-- <a class="brand" href="index.html" title="Home"><img alt="Logo" src="img/logo.png"></a> -->
                    </div>
                </div>

                <div class="col-md-12">
                    <h2>Your Family Doctor</h2>
                   
                </div>
            </div>
        </section>
        <!-- Top Header End -->

        <!-- Header Start -->
        <header id="header">
            <div class="container">
                <nav id="nav-menu-container">
                    <ul class="nav-menu">
                        <li class="home.php"><a href="">Home</a></li>
                        <li><a href="service.php">service</a></li>
                        <li><a href="user_history.php">history</a></li>
                        <li><a href="feedback.php">feedback</a></li>
                         <li><a href="userprofile.php">profile</a></li>
                         <li><a href="logout.php">logout</a></li>

                       
                      
                    </ul>
                </nav>
            </div>
        </header>
        <!-- Header End -->


<div class="container my-5">
  <style>
    h3 {
      color: red;
    }

    label {
      color: red;
      font-weight: 600;
    }

    .btn-primary {
      background-color: red;
      border-color: red;
    }

    .btn-primary:hover {
      background-color: darkred;
      border-color: darkred;
    }

    .form-control:focus {
      border-color: red;
      box-shadow: 0 0 0 0.2rem rgba(255, 0, 0, 0.25);
    }

    .bg-light {
      border: 1px solid red;
    }

    .table-dark th {
      background-color: red !important;
      border-color: red;
    }
  </style>

  <div class="row justify-content-center">
    <!-- Feedback Form -->
    <div class="col-md-6">
      <h3 class="text-center mb-4">Submit Your Feedback</h3>
      <form method="post" class="p-4 border rounded shadow-sm bg-light">
        <div class="form-group mb-3">
          <label for="username">Your Name</label>
          <input type="text" class="form-control form-control-lg" name="name" placeholder="Enter your name" required>
        </div>
        <div class="form-group mb-3">
          <label for="message">Your Feedback</label>
          <textarea class="form-control form-control-lg" name="message" rows="5" placeholder="Enter your feedback here..." required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary btn-block btn-lg">Send Feedback</button>
      </form>

      <?php
      if (isset($_POST['submit'])) {
        $name = $_POST['name'];
        $message = $_POST['message'];

        $sql = mysqli_query($con, "INSERT INTO feedback(name, message, reply,Userid) VALUES('$name', '$message', 'nil','$email')");
        echo "<script>alert('Successfully saved your details...');</script>";
      }
      ?>
    </div>

    <!-- Feedback Table -->
    <div class="col-md-6">
      <h3 class="text-center mb-4">Feedback History</h3>
      <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
          <tr>
            <th>Sl.No</th>
            <th>Name</th>
            <th>Message</th>
            <th>Reply</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $i = 1;
          $sql = mysqli_query($con, "SELECT * FROM feedback where Userid='$email' ORDER BY id DESC");
          while ($row = mysqli_fetch_array($sql)) { ?>
            <tr>
              <td><?php echo $i; ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['message']); ?></td>
              <td><?php echo htmlspecialchars($row['reply']); ?></td>
            </tr>
          <?php $i++; } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

