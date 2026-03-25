<?php
require_once '../includes/session.php';
require_once '../includes/db.php'; // $conn

redirectIfNotLoggedIn();
if (!isAdmin()) {
    header("Location: ../login.php");
    exit();
}

$message = "";
$error = "";

// Handle complaint actions
if (isset($_GET['action'], $_GET['id'])) {
    $complaint_id = (int) $_GET['id'];
    
    if ($_GET['action'] == 'delete') {
        $stmt = $conn->prepare("DELETE FROM complaints WHERE id=?");
        $stmt->bind_param("i", $complaint_id);
        if($stmt->execute()) $message = "Complaint deleted successfully!";
        else $error = "Error deleting complaint.";
    } elseif ($_GET['action'] == 'resolve') {
        $stmt = $conn->prepare("UPDATE complaints 
                                SET status='resolved', resolved_at=NOW(), resolved_by=? 
                                WHERE id=?");
        $stmt->bind_param("ii", $_SESSION['user_id'], $complaint_id);
        if($stmt->execute()) $message = "Complaint marked as resolved!";
        else $error = "Error updating complaint.";
    } elseif ($_GET['action'] == 'reopen') {
        $stmt = $conn->prepare("UPDATE complaints 
                                SET status='in_progress', resolved_at=NULL 
                                WHERE id=?");
        $stmt->bind_param("i", $complaint_id);
        if($stmt->execute()) $message = "Complaint reopened!";
        else $error = "Error reopening complaint.";
    }
}

// Get all complaints with student information
$complaints = [];
$result = $conn->query("SELECT c.*, u.full_name, u.username 
                        FROM complaints c 
                        JOIN users u ON c.student_id = u.id 
                        ORDER BY c.created_at DESC");
if($result){
    while($row = $result->fetch_assoc()){
        $complaints[] = $row;
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/com1.jpeg') no-repeat center center fixed; background-size: cover; padding-top:1px;">
<div class="container" style="background: rgba(255,255,255,0.85); border-radius: 10px; padding: 20px; margin-top:56px;">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Complaints</h2>
            <a href="admin_dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
    </div>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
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
                        <?php foreach ($complaints as $c): ?>
                        <tr>
                            <td><?= $c['id']; ?></td>
                            <td><?= $c['full_name']; ?> (<?= $c['username']; ?>)</td>
                            <td><?= $c['title']; ?></td>
                            <td><?= substr($c['description'], 0, 50); ?>...</td>
                            <td>
                                <span class="badge bg-<?= 
                                    $c['status']=='pending'?'warning':($c['status']=='in_progress'?'info':'success'); 
                                ?>">
                                    <?= ucfirst(str_replace('_',' ',$c['status'])); ?>
                                </span>
                            </td>
                            <td><?= date('M d, Y', strtotime($c['created_at'])); ?></td>
                            <td><?= $c['resolved_at'] ? date('M d, Y', strtotime($c['resolved_at'])) : 'Not Resolved'; ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="manage_complaints.php?action=view&id=<?= $c['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <?php if($c['status']!='resolved'): ?>
                                        <a href="manage_complaints.php?action=resolve&id=<?= $c['id']; ?>" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Resolve
                                        </a>
                                    <?php else: ?>
                                        <a href="manage_complaints.php?action=reopen&id=<?= $c['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-redo"></i> Reopen
                                        </a>
                                    <?php endif; ?>
                                    <a href="manage_complaints.php?action=delete&id=<?= $c['id']; ?>" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($complaints)) echo "<tr><td colspan='8' class='text-center'>No complaints found.</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
