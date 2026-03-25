<?php
require_once '../includes/session.php';
require_once '../includes/db.php'; // $conn (MySQLi)

redirectIfNotLoggedIn();
if (!isWarden()) {
    header("Location: ../login.php");
    exit();
}

$message = '';

// Handle complaint actions
if (isset($_GET['action'], $_GET['id'])) {
    $complaint_id = (int)$_GET['id'];

    if ($_GET['action'] == 'resolve') {
        $user_id = (int)$_SESSION['user_id'];
        $conn->query("UPDATE complaints SET status='resolved', resolved_at=NOW(), resolved_by=$user_id WHERE id=$complaint_id");
        $message = "Complaint marked as resolved!";
    } elseif ($_GET['action'] == 'reopen') {
        $conn->query("UPDATE complaints SET status='in_progress', resolved_at=NULL WHERE id=$complaint_id");
        $message = "Complaint reopened!";
    } elseif ($_GET['action'] == 'delete') {
        $conn->query("DELETE FROM complaints WHERE id=$complaint_id");
        $message = "Complaint deleted successfully!";
    }
}

// Get all complaints with student info
$complaints = [];
$result = $conn->query("SELECT c.*, u.full_name, u.username 
                        FROM complaints c 
                        JOIN users u ON c.student_id = u.id 
                        ORDER BY c.created_at DESC");
while ($row = $result->fetch_assoc()) {
    $complaints[] = $row;
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/com1.jpeg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.85); border-radius: 10px; padding: 20px; ">

<div class="d-flex justify-content-end align-items-center mb-4">
        <a href="warden_dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

<div class="container mt-4">
    <h2>View Complaints</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message; ?></div>
    <?php endif; ?>

    <div class="card mt-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Resolved At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?= $complaint['id']; ?></td>
                            <td><?= $complaint['full_name']; ?> (<?= $complaint['username']; ?>)</td>
                            <td><?= $complaint['title']; ?></td>
                            <td><?= substr($complaint['description'], 0, 50); ?>...</td>
                            <td>
                                <span class="badge bg-<?= 
                                    $complaint['status'] == 'pending' ? 'warning' : 
                                    ($complaint['status'] == 'in_progress' ? 'info' : 'success'); 
                                ?>">
                                    <?= ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                </span>
                            </td>
                            <td><?= date('M d, Y', strtotime($complaint['created_at'])); ?></td>
                            <td><?= $complaint['resolved_at'] ? date('M d, Y', strtotime($complaint['resolved_at'])) : 'Not Resolved'; ?></td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewComplaintModal<?= $complaint['id']; ?>">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <?php if ($complaint['status'] != 'resolved'): ?>
                                        <a href="view_complaints.php?action=resolve&id=<?= $complaint['id']; ?>" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Resolve
                                        </a>
                                    <?php else: ?>
                                        <a href="view_complaints.php?action=reopen&id=<?= $complaint['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-redo"></i> Reopen
                                        </a>
                                    <?php endif; ?>
                                    <a href="view_complaints.php?action=delete&id=<?= $complaint['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this complaint?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- View Complaint Modal -->
                        <div class="modal fade" id="viewComplaintModal<?= $complaint['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Complaint Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <h6>Title: <?= $complaint['title']; ?></h6>
                                        <p><strong>Student:</strong> <?= $complaint['full_name']; ?> (<?= $complaint['username']; ?>)</p>
                                        <p><strong>Status:</strong> 
                                            <span class="badge bg-<?= 
                                                $complaint['status'] == 'pending' ? 'warning' : 
                                                ($complaint['status'] == 'in_progress' ? 'info' : 'success'); 
                                            ?>">
                                                <?= ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                            </span>
                                        </p>
                                        <p><strong>Submitted:</strong> <?= date('M d, Y h:i A', strtotime($complaint['created_at'])); ?></p>
                                        <?php if ($complaint['resolved_at']): ?>
                                            <p><strong>Resolved:</strong> <?= date('M d, Y h:i A', strtotime($complaint['resolved_at'])); ?></p>
                                        <?php endif; ?>
                                        <hr>
                                        <h6>Description:</h6>
                                        <p><?= nl2br($complaint['description']); ?></p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        <?php if ($complaint['status'] != 'resolved'): ?>
                                            <a href="view_complaints.php?action=resolve&id=<?= $complaint['id']; ?>" class="btn btn-success">Mark as Resolved</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
