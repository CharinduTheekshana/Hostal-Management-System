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

// Handle fee actions
if (isset($_GET['action'], $_GET['id'])) {
    $fee_id = (int) $_GET['id'];
    
    if ($_GET['action'] == 'delete') {
        $stmt = $conn->prepare("DELETE FROM fees WHERE id = ?");
        $stmt->bind_param("i", $fee_id);
        if($stmt->execute()) $message = "Fee record deleted successfully!";
        else $error = "Error deleting fee.";
    } elseif ($_GET['action'] == 'mark_paid') {
        $stmt = $conn->prepare("UPDATE fees SET status='paid', paid_date=NOW() WHERE id=?");
        $stmt->bind_param("i", $fee_id);
        // if($stmt->execute()) $message = "Fee marked as paid successfully!";
        // else $error = "Error updating fee.";
    }
}

// Add new fee
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_fee'])) {
    $student_id  = $_POST['student_id'];
    $amount      = $_POST['amount'];
    $due_date    = $_POST['due_date'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO fees (student_id, amount, due_date, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $student_id, $amount, $due_date, $description);

    if ($stmt->execute()) $message = "Fee added successfully!";
    else $error = "Error adding fee.";
}

// Get all fees with student info
$fees = [];
$result = $conn->query("SELECT f.*, u.full_name, u.username 
                        FROM fees f 
                        JOIN users u ON f.student_id = u.id 
                        ORDER BY f.due_date DESC");
if($result){
    while($row = $result->fetch_assoc()){
        $fees[] = $row;
    }
}

// Get students for dropdown
$students = [];
$result2 = $conn->query("SELECT id, username, full_name FROM users WHERE role='student' AND status='active'");
if($result2){
    while($row = $result2->fetch_assoc()){
        $students[] = $row;
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/fee1.jpg') no-repeat center center fixed; background-size: cover; padding-top:1px;">
<div class="container" style="background: rgba(255,255,255,0.65); border-radius: 10px; padding: 20px; margin-top:56px;">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Fees</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFeeModal">
            <i class="fas fa-plus"></i> Add New Fee
        </button>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <div class="card">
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
                        <?php foreach($fees as $fee): ?>
                        <tr>
                            <td><?= $fee['id']; ?></td>
                            <td><?= $fee['full_name']; ?> (<?= $fee['username']; ?>)</td>
                            <td>$<?= number_format($fee['amount'],2); ?></td>
                            <td><?= date('M d, Y', strtotime($fee['due_date'])); ?></td>
                            <td><?= $fee['paid_date'] ? date('M d, Y', strtotime($fee['paid_date'])) : 'Not Paid'; ?></td>
                            <td>
                                <span class="badge bg-<?= $fee['status']=='paid'?'success':'warning'; ?>">
                                    <?= ucfirst($fee['status']); ?>
                                </span>
                            </td>
                            <td><?= $fee['description']; ?></td>
                            <td>
                                <div class="btn-group">
                                    <?php if($fee['status']=='pending'): ?>
                                        <!-- <a href="manage_fees.php?action=mark_paid&id=<?= $fee['id']; ?>" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Mark Paid
                                        </a> -->
                                    <?php endif; ?>
                                    <a href="manage_fees.php?action=edit&id=<?= $fee['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="manage_fees.php?action=delete&id=<?= $fee['id']; ?>" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($fees)) echo "<tr><td colspan='8' class='text-center'>No fees found.</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Fee Modal -->
<div class="modal fade" id="addFeeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Fee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <select class="form-select" name="student_id" required>
                            <option value="">Select Student</option>
                            <?php foreach($students as $student): ?>
                                <option value="<?= $student['id']; ?>"><?= $student['full_name']; ?> (<?= $student['username']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number" class="form-control" name="amount" min="0" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" class="form-control" name="due_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_fee" class="btn btn-primary">Add Fee</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
