<?php
include("../db.php");

// Redirect if not logged in as user
if (!isset($_SESSION['user'])) {
    header("Location: home.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Fetch bookings for this user, joining with service and nurse info
$sql = "SELECT b.id as booking_id, b.created_at, b.status, s.service AS service_name, 
               n.name AS nurse_name
        FROM bookings b
        LEFT JOIN serviceregister s ON b.service_id = s.id
        LEFT JOIN nurseregister n ON b.nurse = n.id
        WHERE b.user = '$user_id'
        ORDER BY b.created_at DESC";

$result = mysqli_query($con, $sql);

if (!$result) {
    die("Error fetching booking history: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Booking History</title>

    <!-- ✅ Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Google Fonts (optional) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 900px;
        }

        h1 {
            font-size: 2rem;
            font-weight: 600;
            color: red; /* 🔴 Title in red */
        }

        .card {
            border: 2px solid red; /* 🔴 Red border */
            border-radius: 1rem;
        }

        table {
            font-size: 0.95rem;
        }

        .badge {
            padding: 0.5em 0.75em;
            font-size: 0.85rem;
        }

        .table-primary th {
            background-color: red !important; /* 🔴 Table header in red */
            color: white;
        }

        .badge.bg-danger {
            background-color: red !important; /* 🔴 Custom red for Cancelled status */
            color: white;
        }
    </style>
</head>
<body>

<main class="container mt-5">
    <div class="text-center mb-4">
        <h1>My Booking History</h1>
    </div>
     <a href="home.php" class="btn btn-light btn-sm"><i class="bi bi-house-door-fill me-1"></i>back to home page!</a>

    <div class="card shadow p-4">
        <?php if (mysqli_num_rows($result) == 0): ?>
            <div class="alert alert-info text-center">You have no booking history.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>Service Name</th>
                            <th>Nurse Assigned</th>
                            <th>Booking Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['service_name']) ?></td>
                                <td><?= htmlspecialchars($row['nurse_name'] ?? 'Not Assigned') ?></td>
                                <td><?= htmlspecialchars(date('F j, Y, g:i a', strtotime($row['created_at']))) ?></td>
                                <td>
                                    <span class="badge 
                                        <?= 
                                            $row['status'] === 'Completed' ? 'bg-success' : 
                                            ($row['status'] === 'Cancelled' ? 'bg-danger' : 'bg-warning text-dark') 
                                        ?>">
                                        <?= htmlspecialchars($row['status'] ?: 'Pending') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
