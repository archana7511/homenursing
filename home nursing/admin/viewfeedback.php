<?php
include ("../db.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Admin</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  <script>
function replyPrompt(feedbackId) {
  const reply = prompt("Enter your reply:");
  if (reply !== null && reply.trim() !== "") {
    // Send reply using fetch to a PHP handler
    fetch("reply_feedback.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: `id=${feedbackId}&reply=${encodeURIComponent(reply)}`
    })
    .then(res => res.text())
    .then(data => {
      alert("Reply sent successfully.");
      location.reload(); // reload if needed
    })
    .catch(err => {
      console.error(err);
      alert("Failed to send reply.");
    });
  }
}
</script>
</head>
 
<body>

  <!-- ======= Header ======= -->
<?php 
include("sidebar.php");
?>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>registered patient</h1>
     
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
       
 <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
             

              <!-- Default Table -->
              <table class="table">


<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-5">

  
  <div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Sl.No</th>
          <th>Name</th>
          <th>Message</th>
         <th>reply</th>
         <th>Action</th>
        
          
    

        </tr>
      </thead>
      <tbody>
        <?php 
        $i = 1;
        $sql = mysqli_query($con, "SELECT * FROM feedback ORDER BY id DESC");
        while($row = mysqli_fetch_array($sql)) { ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['message']; ?></td>
        
          <td><?php echo $row['reply']; ?></td>
        
              <td>
          <button class="btn btn-sm btn-danger" onclick="replyPrompt(<?= $row['id']; ?>)">Reply</button>
        </td>


        </tr>
        <?php $i++; } ?>
      </tbody>
    </table>
  </div>
</div>
