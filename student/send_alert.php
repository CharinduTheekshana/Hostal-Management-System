<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) { header("Location: ../login.php"); exit(); }

$student_id = $_SESSION['user_id'];

// ===== Send Alert =====
$success_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_alert'])) {
    $warden_id = intval($_POST['warden_id']);
    $message = $conn->real_escape_string($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO emergency_alerts (student_id, warden_id, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $student_id, $warden_id, $message);
    $stmt->execute();

    $stmt2 = $conn->prepare("SELECT phone FROM users WHERE id=?");
    $stmt2->bind_param("i",$warden_id);
    $stmt2->execute();
    $phone = $stmt2->get_result()->fetch_assoc()['phone'];

    $success_message = "Emergency alert sent to $phone!";
}

// ===== Edit Alert =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_alert'])) {
    $alert_id = intval($_POST['alert_id']);
    $message = $conn->real_escape_string($_POST['message']);
    $stmt = $conn->prepare("UPDATE emergency_alerts SET message=? WHERE id=? AND student_id=?");
    $stmt->bind_param("sii",$message,$alert_id,$student_id);
    $stmt->execute();
    $success_message = "Alert updated successfully!";
}

// ===== Delete Alert =====
if (isset($_GET['delete'])) {
    $alert_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM emergency_alerts WHERE id=? AND student_id=?");
    $stmt->bind_param("ii",$alert_id,$student_id);
    $stmt->execute();
    $success_message = "Alert deleted successfully!";
}

// ===== Fetch wardens =====
$wardens = $conn->query("SELECT id, full_name, email, phone, profile_pic FROM users WHERE role='warden'")->fetch_all(MYSQLI_ASSOC);

// ===== Fetch student alerts =====
$alerts = $conn->query("SELECT ea.*, u.full_name as warden_name, u.phone as warden_phone 
                        FROM emergency_alerts ea
                        JOIN users u ON ea.warden_id=u.id
                        WHERE ea.student_id=$student_id
                        ORDER BY ea.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<div class="container mt-4">
    <h2>Warden Details & Emergency Alerts</h2>

    <?php if($success_message): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>

    <!-- ===== Warden Details & Send Alert ===== -->
    <div class="row justify-content-center">
    <?php foreach($wardens as $w): ?>
        <div class="col-md-4 d-flex justify-content-center">
            <div class="card mb-4 shadow-sm" style="width: 22rem;">
                <div class="card-body d-flex flex-column align-items-center"> <!-- center align -->
                    <?php if(!empty($w['profile_pic']) && file_exists("../uploads/images/".$w['profile_pic'])): ?>
                        <img src="../uploads/images/<?= htmlspecialchars($w['profile_pic']) ?>" class="rounded-circle mb-3" width="140" height="140">
                    <?php else: ?>
                        <img src="../images/default-profile.png" class="rounded-circle mb-3" width="140" height="140">
                    <?php endif; ?>

                    <h5 class="card-title"><?= htmlspecialchars($w['full_name']) ?></h5>
                    <p>Email: <?= htmlspecialchars($w['email']) ?></p>
                    <p>Phone: <?= htmlspecialchars($w['phone']) ?></p>

                    <!-- Send Alert Form -->
                    <form method="POST" class="w-100">
                        <input type="hidden" name="send_alert" value="1">
                        <input type="hidden" name="warden_id" value="<?= $w['id'] ?>">
                        <div class="mb-2">
                            <textarea name="message" class="form-control" rows="3" required>Emergency! Please respond immediately.</textarea>
                        </div>
                        <button class="btn btn-danger btn-sm w-100">Send Alert</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>



    <!-- ===== Alerts Table ===== -->
    <?php if($alerts): ?>
        <h3>Your Sent Alerts</h3>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Warden</th>
                    <th>Message</th>
                    <th>Phone</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($alerts as $a): ?>
                    <tr>
                        <td><?= $a['id'] ?></td>
                        <td><?= htmlspecialchars($a['warden_name']) ?></td>
                        <td><?= htmlspecialchars($a['message']) ?></td>
                        <td><?= htmlspecialchars($a['warden_phone']) ?></td>
                        <td><?= date("M d, Y H:i",strtotime($a['created_at'])) ?></td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $a['id'] ?>">Edit</button>
                            <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?= $a['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">Edit Alert</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="alert_id" value="<?= $a['id'] ?>">
                                        <input type="hidden" name="edit_alert" value="1">
                                        <div class="mb-3">
                                            <label>Message</label>
                                            <textarea name="message" class="form-control" required><?= htmlspecialchars($a['message']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary" type="submit">Update</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No alerts sent yet.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
