<?php
// warden/view_alerts.php

require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isWarden()) {
    header("Location: ../login.php");
    exit();
}

$warden_id = $_SESSION['user_id'];

// Get emergency alerts for this warden
$alerts = $conn->query("
    SELECT ea.id, ea.message, ea.created_at, u.full_name AS student_name
    FROM emergency_alerts ea
    JOIN users u ON ea.student_id = u.id
    WHERE ea.warden_id = $warden_id
    ORDER BY ea.created_at DESC
");
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/em2.jpeg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.85); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <h2 class="mb-4">Emergency Alerts</h2>

    <?php if ($alerts->num_rows > 0): ?>
        <div class="row">
            <?php while($alert = $alerts->fetch_assoc()): ?>
                <div class="col-md-6">
                    <div class="card mb-3 shadow-sm">
                        <div class="card-header bg-danger text-white">
                            <strong><?= htmlspecialchars($alert['student_name']); ?></strong> sent an alert
                        </div>
                        <div class="card-body">
                            <p><?= htmlspecialchars($alert['message']); ?></p>
                            <small class="text-muted">Sent on: <?= date('M d, Y H:i', strtotime($alert['created_at'])); ?></small>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No emergency alerts at the moment.
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
