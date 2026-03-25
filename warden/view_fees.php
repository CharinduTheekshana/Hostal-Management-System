<?php
require_once '../includes/session.php';
require_once '../includes/db.php'; // $conn (MySQLi)

redirectIfNotLoggedIn();
if (!isWarden()) {
    header("Location: ../login.php");
    exit();
}

$message = '';

// Handle fee actions
if (isset($_GET['action'], $_GET['id'])) {
    $fee_id = (int)$_GET['id'];

    if ($_GET['action'] == 'mark_paid') {
        $conn->query("UPDATE fees SET status='paid', paid_date=NOW() WHERE id=$fee_id");
        $message = "Fee marked as paid successfully!";
    } elseif ($_GET['action'] == 'mark_pending') {
        $conn->query("UPDATE fees SET status='pending', paid_date=NULL WHERE id=$fee_id");
        $message = "Fee marked as pending successfully!";
    } elseif ($_GET['action'] == 'delete') {
        $conn->query("DELETE FROM fees WHERE id=$fee_id");
        $message = "Fee record deleted successfully!";
    }
}

// Get all fees with student info
$fees = [];
$result = $conn->query("SELECT f.*, u.full_name, u.username 
                        FROM fees f 
                        JOIN users u ON f.student_id = u.id 
                        ORDER BY f.due_date DESC");
while ($row = $result->fetch_assoc()) {
    $fees[] = $row;
}

// Calculate totals
$total_paid = $conn->query("SELECT SUM(amount) AS total FROM fees WHERE status='paid'")->fetch_assoc()['total'] ?? 0;
$total_pending = $conn->query("SELECT SUM(amount) AS total FROM fees WHERE status='pending'")->fetch_assoc()['total'] ?? 0;
$total_overdue = $conn->query("SELECT SUM(amount) AS total FROM fees WHERE status='overdue'")->fetch_assoc()['total'] ?? 0;
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/fee1.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.45); border-radius: 10px; padding: 20px; ">

<div class="d-flex justify-content-end align-items-center mb-4">
        <a href="warden_dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

<style>
    .card {
        transition: transform 0.3s, box-shadow 0.3s;
        border-radius: 15px;
    }
    .card:hover {
        transform: translateY(-10px); /* lift up */
        box-shadow: 0 10px 20px rgba(0,0,0,0.3); /* deeper shadow */
        cursor: pointer;
    }
</style>

<div class="container mt-4">
    <h2>View Fees</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message; ?></div>
    <?php endif; ?>

    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="card bg-dark text-white text-center">
                <div class="card-body">
                    <h5>Total Paid</h5>
                    <h3>Rs. <?= number_format($total_paid, 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-dark text-white text-center">
                <div class="card-body">
                    <h5>Pending Payment</h5>
                    <h3>Rs. <?= number_format($total_pending, 2); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card bg-dark text-white text-center">
                <div class="card-body">
                    <h5>Overdue Payment</h5>
                    <h3>Rs. <?= number_format($total_overdue, 2); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h5>Fee Details</h5></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Paid Date</th>
                            <th>Status</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fees as $fee): ?>
                        <tr>
                            <td><?= $fee['id']; ?></td>
                            <td><?= $fee['full_name']; ?> (<?= $fee['username']; ?>)</td>
                            <td><?= number_format($fee['amount'], 2); ?></td>
                            <td><?= date('M d, Y', strtotime($fee['due_date'])); ?></td>
                            <td><?= $fee['paid_date'] ? date('M d, Y', strtotime($fee['paid_date'])) : 'Not Paid'; ?></td>
                            <td>
                                <span class="badge bg-<?= $fee['status'] == 'paid' ? 'success' : ($fee['status'] == 'pending' ? 'warning' : 'danger'); ?>">
                                    <?= ucfirst($fee['status']); ?>
                                </span>
                            </td>
                            <td><?= $fee['description']; ?></td>
                            <td>
                                <div class="btn-group">
                                    <?php if ($fee['status'] == 'pending' || $fee['status'] == 'overdue'): ?>
                                        <a href="view_fees.php?action=mark_paid&id=<?= $fee['id']; ?>" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Mark Paid
                                        </a>
                                    <?php else: ?>
                                        <a href="view_fees.php?action=mark_pending&id=<?= $fee['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-clock"></i> Mark Pending
                                        </a>
                                    <?php endif; ?>
                                    <a href="view_fees.php?action=delete&id=<?= $fee['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this fee record?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
