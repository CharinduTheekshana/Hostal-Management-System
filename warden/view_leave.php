<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();

// Only warden can access
if (!isWarden()) {
    header("Location: ../login.php");
    exit();
}

// Handle Approve / Reject action
if (isset($_GET['id'], $_GET['action'])) {
    $leave_id = $_GET['id'];
    $action = $_GET['action']; // 'approve' or 'reject'

    if ($action === 'approve') {
        $status = 'approved';
    } elseif ($action === 'reject') {
        $status = 'rejected';
    } else {
        $status = null;
    }

    if ($status) {
        $stmt = $conn->prepare("UPDATE student_leaves SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $leave_id);
        $stmt->execute();
        header("Location: view_leave.php");
        exit();
    }
}

// Fetch all leave requests
$result = $conn->query("
    SELECT sl.*, u.full_name, r.room_number 
    FROM student_leaves sl
    JOIN users u ON sl.student_id = u.id
    LEFT JOIN room_allocations ra ON ra.student_id = u.id AND ra.status='active'
    LEFT JOIN rooms r ON ra.room_id = r.id
    ORDER BY sl.created_at DESC
");
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<!-- <body style="background: url('../uploads/images/hos6.jpg') no-repeat center center fixed; background-size: cover;"> -->
<div class="container mt-4" style="background: rgba(255,255,255,0.75); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <h2>Student Leave Requests</h2>

    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Student</th>
                    <th>Room Number</th>
                    <th>Reason</th>
                    <th>Leave Type</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['full_name']); ?></td>
                            <td><?= htmlspecialchars($row['room_number'] ?? '-'); ?></td>
                            <td><?= htmlspecialchars($row['reason']); ?></td>
                            <td><?= htmlspecialchars($row['leave_type']); ?></td>
                            <td><?= date("M d, Y H:i", strtotime($row['start_date'])); ?></td>
                            <td><?= date("M d, Y H:i", strtotime($row['end_date'])); ?></td>
                            <td>
                                <span class="badge <?= $row['status']=='pending'?'bg-warning':($row['status']=='approved'?'bg-success':'bg-danger'); ?>">
                                    <?= ucfirst($row['status']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($row['status'] == 'pending'): ?>
                                    <a href="view_leave.php?id=<?= $row['id']; ?>&action=approve" class="btn btn-success btn-sm">Approve</a>
                                    <a href="view_leave.php?id=<?= $row['id']; ?>&action=reject" class="btn btn-danger btn-sm">Reject</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No leave requests found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
