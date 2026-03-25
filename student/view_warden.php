<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) { 
    header("Location: ../login.php"); 
    exit(); 
}

// ---------- Handle Send Alert ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_alert'])) {
    $warden_id = $_POST['warden_id'];
    $message   = $_POST['message'];
    $student_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO emergency_alerts (student_id, warden_id, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $student_id, $warden_id, $message);
    if ($stmt->execute()) {
        $_SESSION['alert_success'] = "Emergency alert sent successfully!";
    } else {
        $_SESSION['alert_error'] = "Failed to send alert.";
    }
    $stmt->close();
    header("Location: view_warden.php");
    exit();
}

// ---------- Handle Edit Alert ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_alert'])) {
    $alert_id = $_POST['alert_id'];
    $message  = $_POST['message'];

    $stmt = $conn->prepare("UPDATE emergency_alerts SET message = ? WHERE id = ? AND student_id = ?");
    $stmt->bind_param("sii", $message, $alert_id, $_SESSION['user_id']);
    if ($stmt->execute()) {
        $_SESSION['alert_success'] = "Alert updated successfully!";
    } else {
        $_SESSION['alert_error'] = "Failed to update alert.";
    }
    $stmt->close();
    header("Location: view_warden.php");
    exit();
}

// ---------- Handle Delete Alert ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_alert'])) {
    $alert_id = $_POST['alert_id'];

    $stmt = $conn->prepare("DELETE FROM emergency_alerts WHERE id = ? AND student_id = ?");
    $stmt->bind_param("ii", $alert_id, $_SESSION['user_id']);
    if ($stmt->execute()) {
        $_SESSION['alert_success'] = "Alert deleted successfully!";
    } else {
        $_SESSION['alert_error'] = "Failed to delete alert.";
    }
    $stmt->close();
    header("Location: view_warden.php");
    exit();
}

// Get warden details
$wardens = [];
$result = $conn->query("SELECT id, full_name, email, phone, profile_pic FROM users WHERE role='warden'");
while ($row = $result->fetch_assoc()) {
    $wardens[] = $row;
}

// Get all emergency alerts sent by student
$alerts = [];
$student_id = $_SESSION['user_id'];
$alertResult = $conn->query("SELECT a.id, a.warden_id, a.message, a.created_at, u.full_name, u.phone 
                             FROM emergency_alerts a 
                             JOIN users u ON a.warden_id = u.id 
                             WHERE a.student_id = $student_id 
                             ORDER BY a.created_at DESC");
while ($row = $alertResult->fetch_assoc()) {
    $alerts[] = $row;
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/pro2.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.75); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <h2 class="mb-4">Warden Details</h2>

    <!-- Success / Error Alerts -->
    <?php if (isset($_SESSION['alert_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['alert_success']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['alert_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['alert_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['alert_error']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['alert_error']); ?>
    <?php endif; ?>

    <!-- Warden Cards -->
    <div class="row justify-content-center">
        <?php if (!empty($wardens)): ?>
            <?php foreach ($wardens as $warden): ?>
                <div class="col-md-4 d-flex justify-content-center">
                    <div class="card mb-4 shadow-sm text-center" style="width: 22rem;">
                        <div class="card-body text-center">
                            <?php 
                            $img_path = "../uploads/images/" . $warden['profile_pic'];
                            if (!empty($warden['profile_pic']) && file_exists($img_path)): 
                            ?>
                                <img src="<?= $img_path; ?>" 
                                     alt="<?= htmlspecialchars($warden['full_name']); ?>" 
                                     class="rounded-circle mb-3" width="120" height="120">
                            <?php else: ?>
                                <img src="../images/default-profile.png" 
                                     class="rounded-circle mb-3" 
                                     width="120" height="120" alt="Default Profile">
                            <?php endif; ?>

                            <h5 class="card-title"><?= htmlspecialchars($warden['full_name']); ?></h5>
                            <p class="card-text mb-1"><strong>Email:</strong> <?= htmlspecialchars($warden['email']); ?></p>
                            <p class="card-text"><strong>Phone:</strong> <?= htmlspecialchars($warden['phone']); ?></p>

                            <!-- Emergency Button -->
                            <button class="btn btn-danger mt-2" data-bs-toggle="modal" data-bs-target="#emergencyModal<?= $warden['id']; ?>">
                                <i class="fas fa-exclamation-triangle"></i> Send Emergency Alert
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Emergency Modal -->
                <div class="modal fade" id="emergencyModal<?= $warden['id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title">Send Emergency Alert</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form method="POST">
                                    <input type="hidden" name="warden_id" value="<?= $warden['id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Alert Message</label>
                                        <textarea name="message" class="form-control" rows="3" required>Emergency! Please respond immediately.</textarea>
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" name="send_alert" class="btn btn-danger">
                                            <i class="fas fa-paper-plane"></i> Send Alert
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Emergency Modal -->
            <?php endforeach; ?>
        <?php else: ?>
            <p>No wardens found.</p>
        <?php endif; ?>
    </div>

    <!-- Alerts Table -->
    <div class="card mt-4 mb-4 shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Your Emergency Alerts</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($alerts)): ?>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Warden</th>
                            <th>Message</th>
                            <th>Phone</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alerts as $alert): ?>
                            <tr>
                                <td><?= htmlspecialchars($alert['full_name']); ?></td>
                                <td><?= htmlspecialchars($alert['message']); ?></td>
                                <td><?= htmlspecialchars($alert['phone']); ?></td>
                                <td><?= htmlspecialchars($alert['created_at']); ?></td>
                                <td>
                                    <!-- Edit Button -->
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editAlertModal<?= $alert['id']; ?>">Edit</button>

                                    <!-- Delete Button -->
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        <input type="hidden" name="alert_id" value="<?= $alert['id']; ?>">
                                        <button type="submit" name="delete_alert" class="btn btn-sm btn-danger">Delete</button>
                                    </form>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editAlertModal<?= $alert['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning text-dark">
                                                    <h5 class="modal-title">Edit Emergency Alert</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form method="POST">
                                                        <input type="hidden" name="alert_id" value="<?= $alert['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">Message</label>
                                                            <textarea name="message" class="form-control" rows="3" required><?= htmlspecialchars($alert['message']); ?></textarea>
                                                        </div>
                                                        <div class="d-grid">
                                                            <button type="submit" name="edit_alert" class="btn btn-warning">Update Alert</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Edit Modal -->
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No alerts sent yet.</p>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
