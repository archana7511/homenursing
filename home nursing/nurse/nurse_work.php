<?php
include("../db.php");

// Redirect if not logged in as nurse
if (!isset($_SESSION['nurse'])) {
    header("Location: home.php");
    exit();
}

$nurse_id = $_SESSION['nurse']['id'];

// Process status update if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['status'])) {
    $booking_id = intval($_POST['booking_id']);
    $status = $_POST['status'] === 'Completed' ? 'Completed' : 'In Progress';

    // Update booking status in DB
    $update_sql = "UPDATE bookings SET status = '$status' WHERE id = $booking_id AND nurse = '$nurse_id'";
    mysqli_query($con, $update_sql);
}

// Fetch bookings assigned to this nurse
$sql = "SELECT b.id as booking_id, b.service_id, b.created_at, b.status, u.name AS patient_name, s.service AS service
        FROM bookings b
        LEFT JOIN registration u ON b.user = u.id
        LEFT JOIN serviceregister s ON b.service_id = s.id
        WHERE b.nurse = '$nurse_id'
        ORDER BY b.created_at DESC";

$result = mysqli_query($con, $sql);

if (!$result) {
    die("Error fetching assigned work: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>My Assigned Work</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<main class="main container mt-4">
    <h1 class="bg-danger text-white p-2 rounded">My Assigned Work</h1>
 <a href="home.php" class="btn btn-light btn-sm"><i class="bi bi-house-door-fill me-1"></i>back to home page !</a>
    <?php if (mysqli_num_rows($result) == 0): ?>
        <div class="alert alert-info">You have no assigned work at the moment.</div>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr>
                    <th>Service ID</th>
                    <th>Service Name</th>
                    <th>Patient</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                        $status = $row['status'];
                        $row_class = ($status === 'Completed') ? '' : 'table-danger';
                        $badge_class = ($status === 'Completed') ? 'bg-success' : 'bg-danger';
                        $display_status = $status ?: 'Not Set';
                    ?>
                    <tr class="<?= $row_class ?>">
                        <td><?= htmlspecialchars($row['service_id']) ?></td>
                        <td><?= htmlspecialchars($row['service']) ?></td>
                        <td><?= htmlspecialchars($row['patient_name']) ?></td>
                        <td><?= htmlspecialchars($row['created_at']) ?></td>
                        <td>
                            <span class="badge <?= $badge_class ?>">
                                <?= htmlspecialchars($display_status) ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" style="margin:0;">
                                <input type="hidden" name="booking_id" value="<?= $row['booking_id'] ?>">
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="" disabled <?= empty($status) ? 'selected' : '' ?>>Choose...</option>
                                    <option value="In Progress" <?= ($status === 'In Progress') ? 'selected' : '' ?>>In Progress</option>
                                    <option value="Completed" <?= ($status === 'Completed') ? 'selected' : '' ?>>Completed</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
