<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Get student's fees
$fees = $conn->query("SELECT * FROM fees WHERE student_id = $student_id ORDER BY due_date DESC");

// Calculate totals
$total_paid = $conn->query("SELECT SUM(amount) FROM fees WHERE student_id = $student_id AND status = 'paid'")->fetch_row()[0];
$total_pending = $conn->query("SELECT SUM(amount) FROM fees WHERE student_id = $student_id AND status = 'pending'")->fetch_row()[0];
$total_overdue = $conn->query("SELECT SUM(amount) FROM fees WHERE student_id = $student_id AND status = 'overdue'")->fetch_row()[0];
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/fee1.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.45); border-radius: 10px; padding: 20px; ">

<!-- Hover effect styling -->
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Fees</h2>
        <a href="student_dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
    
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Paid</h5>
                    <h3>Rs. <?php echo number_format($total_paid, 2); ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Pending Payment</h5>
                    <h3>Rs. <?php echo number_format($total_pending, 2); ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body text-center">
                    <h5 class="card-title">Overdue Payment</h5>
                    <h3>Rs. <?php echo number_format($total_overdue, 2); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Fee Details</h5>
        </div>
        <div class="card-body">
            <?php if ($fees->num_rows == 0): ?>
                <div class="alert alert-info">
                    No fee records found.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Paid Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($fee = $fees->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $fee['description']; ?></td>
                                <td>$<?php echo number_format($fee['amount'], 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($fee['due_date'])); ?></td>
                                <td><?php echo $fee['paid_date'] ? date('M d, Y', strtotime($fee['paid_date'])) : 'Not Paid'; ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $fee['status'] == 'paid' ? 'success' : 
                                            ($fee['status'] == 'pending' ? 'warning' : 'danger'); 
                                    ?>">
                                        <?php echo ucfirst($fee['status']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            <h5>Payment Instructions</h5>
        </div>
        <div class="card-body">
            <p>To make a payment, please visit the hostel office during working hours (9 AM - 5 PM, Monday to Friday).</p>
            <p>Accepted payment methods:</p>
            <ul>
                <li>Cash</li>
                <li>Credit/Debit Card</li>
                <li>Bank Transfer</li>
            </ul>
            <p>For any payment-related queries, please contact the hostel warden.</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>