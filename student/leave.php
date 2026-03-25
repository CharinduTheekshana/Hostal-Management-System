<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$message = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['leave_type'])) {
    $leave_type = $_POST['leave_type'];

    if ($leave_type === 'Lectures') {
        $from_date = $_POST['lecture_date'];
        $from_time = $_POST['from_time'];
        $to_time = $_POST['to_time'];

        $start_datetime = $from_date . ' ' . $from_time;
        $end_datetime = $from_date . ' ' . $to_time;
        $reason = ''; // Optional for lectures

    } else { // Go Home or Other
        $from_date = $_POST['other_from_date'];
        $to_date = $_POST['other_to_date'];
        $reason = $_POST['reason'] ?? '';

        $start_datetime = $from_date . ' 00:00:00';
        $end_datetime = $to_date . ' 23:59:59';
    }

    $stmt = $conn->prepare("INSERT INTO student_leaves (student_id, leave_type, start_date, end_date, reason, status, created_at) VALUES (?, ?, ?, ?, ?, 'pending', NOW())");
    $stmt->bind_param("issss", $student_id, $leave_type, $start_datetime, $end_datetime, $reason);

    if ($stmt->execute()) {
        $message = "Leave request submitted successfully!";
    } else {
        $error = "Failed to submit leave request. Try again!";
    }
}

// Fetch all leave requests for this student
$leaves = $conn->query("SELECT * FROM student_leaves WHERE student_id = $student_id ORDER BY created_at DESC");
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/leave_bg.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.85); border-radius: 10px; padding: 20px; max-width: 1000px;">


    <div class="d-flex justify-content-end align-items-center mb-4">
        <!-- <h2>Student Profile</h2> -->
        <a href="student_dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

<?php if($message): ?>
    <div class="alert alert-success"><?= $message; ?></div>
<?php endif; ?>
<?php if($error): ?>
    <div class="alert alert-danger"><?= $error; ?></div>
<?php endif; ?>

<h2>📝 Apply for Leave</h2>
<form method="POST">
    <div class="mb-3">
        <label class="form-label">Leave Type</label>
        <select class="form-select" id="leave_type" name="leave_type" required>
            <option value="">Select Leave Type</option>
            <option value="Lectures">Lectures</option>
            <option value="Go Home">Go Home</option>
            <option value="Other">Other</option>
        </select>
    </div>

    <!-- Lectures fields -->
    <div id="lectureFields" style="display:none;">
        <div class="row">
            <div class="col mb-3">
                <label class="form-label">Date</label>
                <input type="date" class="form-control" name="lecture_date">
            </div>
            <div class="col mb-3">
                <label class="form-label">From Time</label>
                <input type="time" class="form-control" name="from_time">
            </div>
            <div class="col mb-3">
                <label class="form-label">To Time</label>
                <input type="time" class="form-control" name="to_time">
            </div>
        </div>
    </div>

    <!-- Go Home / Other fields -->
    <div id="otherFields" style="display:none;">
        <div class="row">
            <div class="col mb-3">
                <label class="form-label">From Date</label>
                <input type="date" class="form-control" name="other_from_date">
            </div>
            <div class="col mb-3">
                <label class="form-label">To Date</label>
                <input type="date" class="form-control" name="other_to_date">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Reason (optional for Other)</label>
            <textarea class="form-control" name="reason" rows="3"></textarea>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Submit Leave Request</button>
</form>

<!-- Display all leave requests -->
<h3 class="mt-5">My Leave Requests</h3>
<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Leave Type</th>
                <th>From</th>
                <th>To</th>
                <th>Reason</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if($leaves->num_rows > 0): ?>
                <?php while($row = $leaves->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['leave_type']); ?></td>
                        <td><?= date("M d, Y H:i", strtotime($row['start_date'])); ?></td>
                        <td><?= date("M d, Y H:i", strtotime($row['end_date'])); ?></td>
                        <td><?= htmlspecialchars($row['reason']); ?></td>
                        <td>
                            <span class="badge <?= $row['status']=='pending'?'bg-warning':($row['status']=='approved'?'bg-success':'bg-danger'); ?>">
                                <?= ucfirst($row['status']); ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center">No leave requests found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</div>

<script>
document.getElementById('leave_type').addEventListener('change', function() {
    let type = this.value;
    let lectureFields = document.getElementById('lectureFields');
    let otherFields = document.getElementById('otherFields');

    if(type === 'Lectures') {
        lectureFields.style.display = 'block';
        otherFields.style.display = 'none';
        document.querySelector('input[name="lecture_date"]').required = true;
        document.querySelector('input[name="from_time"]').required = true;
        document.querySelector('input[name="to_time"]').required = true;
        document.querySelector('input[name="other_from_date"]').required = false;
        document.querySelector('input[name="other_to_date"]').required = false;
        document.querySelector('textarea[name="reason"]').required = false;
    } else if(type === 'Go Home' || type === 'Other') {
        lectureFields.style.display = 'none';
        otherFields.style.display = 'block';
        document.querySelector('input[name="lecture_date"]').required = false;
        document.querySelector('input[name="from_time"]').required = false;
        document.querySelector('input[name="to_time"]').required = false;
        document.querySelector('input[name="other_from_date"]').required = true;
        document.querySelector('input[name="other_to_date"]').required = true;
        document.querySelector('textarea[name="reason"]').required = (type==='Other');
    } else {
        lectureFields.style.display = 'none';
        otherFields.style.display = 'none';
    }
});
</script>

<?php include '../includes/footer.php'; ?>
