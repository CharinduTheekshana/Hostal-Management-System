<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Get student's complaints
$complaints = $conn->query("SELECT * FROM complaints WHERE student_id = $student_id ORDER BY created_at DESC");
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/com1.jpeg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.85); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <div class="d-flex justify-content-end align-items-center mb-4">
        <a href="student_dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Complaints</h2>
        <a href="add_complaint.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Complaint
        </a>
    </div>

    <?php if ($complaints->num_rows == 0): ?>
        <div class="alert alert-info">
            You haven't submitted any complaints yet. <a href="add_complaint.php">Submit your first complaint</a>.
        </div>
    <?php else: ?>
        <div class="row">
            <?php while($complaint = $complaints->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card complaint-card complaint-<?php echo $complaint['status']; ?>">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title mb-0"><?php echo $complaint['title']; ?></h5>
                        <span class="badge bg-<?php 
                            echo $complaint['status'] == 'pending' ? 'warning' : 
                                ($complaint['status'] == 'in_progress' ? 'info' : 'success'); 
                        ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?php echo $complaint['description']; ?></p>
                        <div class="d-flex justify-content-between text-muted">
                            <small>Submitted: <?php echo date('M d, Y', strtotime($complaint['created_at'])); ?></small>
                            <?php if ($complaint['resolved_at']): ?>
                                <small>Resolved: <?php echo date('M d, Y', strtotime($complaint['resolved_at'])); ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
</div>

<?php include '../includes/footer.php'; ?>