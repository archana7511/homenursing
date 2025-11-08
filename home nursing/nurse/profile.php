<?php
session_start();
include '../db.php';

// Redirect if nurse is not logged in
if (!isset($_SESSION['nurse'])) {
    header("Location: index.php");
    exit;
}

$id = $_SESSION['nurse'];
$nurse = $id['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $ema = $_POST['ema'];
    $address = $_POST['address'];
    $qualification =$_POST['qualification'];
    $experience =$_POST['experience'];
    $password = $_POST['pswd'];
    $username = $_POST['username'];

    $sql = "UPDATE nurseregister SET name='$name', mobile='$phone', address='$address', email='$ema',qualification='$qualification',experience='$experience', password='$password', username='$username' WHERE id='$nurse'";
    if (mysqli_query($con, $sql)) {
        $result = mysqli_query($con, "SELECT * FROM nurseregister WHERE id ='$nurse'");
        $_SESSION['nurse'] = mysqli_fetch_assoc($result);
        $success = "Profile updated successfully";
    } else {
        $error = "Failed to update profile";
    }
}
$id = $_SESSION['nurse'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Nurse Profile</title>

    <!-- Bootstrap & CSS -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />

    <style>
        /* Red styling for labels */
        .form-floating label {
            color: #dc3545; /* Bootstrap danger red */
            font-weight: 600;
        }

        /* Red border and background for invalid inputs */
        input:invalid,
        textarea:invalid {
            border: 2px solid #dc3545 !important;
            background-color: #fceaea;
        }

        /* Style for error messages */
        .text-danger {
            color: #dc3545 !important;
            font-weight: 700;
            background-color: #f8d7da;
            padding: 5px 10px;
            border-radius: 5px;
        }

        /* Make error alert consistent */
        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
            border-color: #f5c2c7;
        }

        /* Hover effect for red button */
        .btn-danger:hover {
            background-color: #a71d2a !important;
            transform: scale(1.05);
        }

        /* Rounded circle hover */
        .rounded-circle {
            border: 4px solid #dc3545;
            transition: transform 0.3s ease-in-out;
        }

        .rounded-circle:hover {
            transform: scale(1.1);
        }

        /* Form controls with rounded corners */
        .form-control {
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <?php include("sidebar.php"); ?>

    <main id="main" class="main">
 <a href="home.php" class="btn btn-light btn-sm"><i class="bi bi-house-door-fill me-1"></i>back to home page</a>
        <div class="container-fluid bg-gradient-primary text-white text-center py-5">
            <h1 class="display-4 fw-bold text-danger">Welcome <?= htmlspecialchars($id['name']) ?>!</h1>
            <p class="lead">Manage and update your profile details below.</p>
        </div>

        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10 col-sm-12">
                    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                        <div class="card-header text-center bg-danger text-white py-4">
                            <h5 class="fw-bold m-0">Profile Details</h5>
                        </div>
                        <div class="card-body p-4">

                            <?php if (isset($success)) : ?>

                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>✅ Success:</strong> <?= htmlspecialchars($success) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php elseif (isset($error)) : ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?= htmlspecialchars($error) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>

                            <div class="text-center mb-4">
                                <img src="user/img/pp.png" alt="Profile Avatar" class="rounded-circle shadow-lg" width="50" />
                            </div>

                            <form action="" method="POST" onsubmit="return validateProfileForm()">
                                <input type="hidden" name="nurse" value="<?= $id['id'] ?>" />

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" id="name" class="form-control border-danger" name="name" value="<?= htmlspecialchars($id['name']) ?>" required />
                                            <label for="name"><i class="bi bi-person"></i> Full Name</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="phone" id="phone" class="form-control border-danger" name="phone" value="<?= htmlspecialchars($id['mobile']) ?>" required />
                                            <label for="phone">📞 Phone Number</label>
                                            <div id="phoneError" class="text-danger small"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" id="email" class="form-control border-danger" name="ema" value="<?= htmlspecialchars($id['email']) ?>" required />
                                            <label for="email">✉️ Email</label>
                                            <div id="emailError" class="text-danger small"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <textarea id="address" name="address" class="form-control border-danger" rows="3" required><?= htmlspecialchars($id['address']) ?></textarea>
                                            <label for="address">🏠 Address</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <textarea id="pin" name="pswd" class="form-control border-danger" rows="3" required><?= htmlspecialchars($id['password']) ?></textarea>
                                            <label for="pin">🔒 Password</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <textarea id="username" name="username" class="form-control border-danger" rows="3" required><?= htmlspecialchars($id['username']) ?></textarea>
                                            <label for="username">👤 Username</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <textarea id="qualification" name="qualification" class="form-control border-danger" rows="3" required><?= htmlspecialchars($id['qualification']) ?></textarea>
                                            <label for="qualification">🎓 Qualification</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <textarea id="experience" name="experience" class="form-control border-danger" rows="3" required><?= htmlspecialchars($id['experience']) ?></textarea>
                                            <label for="experience">💼 Experience</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" name="update" class="btn btn-danger btn-lg px-5 fw-bold shadow-sm">
                                        <i class="fas fa-save"></i> Update Profile
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Validation JS -->
    <script>
        function validateProfileForm() {
            let isValid = true;

            const phone = document.getElementById('phone').value;
            const phoneError = document.getElementById('phoneError');
            phoneError.textContent = '';
            if (!/^[6789]\d{9}$/.test(phone)) {
                phoneError.textContent = '⚠️ Phone number must be 10 digits & start with 6, 7, 8, or 9.';
                isValid = false;
            }

            const email = document.getElementById('email').value;
            const emailError = document.getElementById('emailError');
            emailError.textContent = '';
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                emailError.textContent = '⚠️ Please enter a valid email.';
                isValid = false;
            }

            return isValid;
        }
    </script>

    <!-- Bootstrap JS -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
