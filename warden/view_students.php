<?php
// warden/view_students.php

require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isWarden()) {
    header("Location: ../login.php");
    exit();
}

$message = '';

// Handle activate/deactivate
if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($_GET['action'] == 'deactivate') {
        $conn->query("UPDATE users SET status='inactive' WHERE id=$id");
        $message = "Student deactivated!";
    } elseif ($_GET['action'] == 'activate') {
        $conn->query("UPDATE users SET status='active' WHERE id=$id");
        $message = "Student activated!";
    }
}

// Get students
$students = [];
$res = $conn->query("
    SELECT 
        u.id, u.full_name, u.username, u.email, u.phone, u.status, u.profile_pic,
        r.room_number, ra.allocated_date
    FROM users u
    LEFT JOIN room_allocations ra ON u.id = ra.student_id AND ra.status='active'
    LEFT JOIN rooms r ON ra.room_id = r.id
    WHERE u.role='student'
    ORDER BY u.full_name
");
while ($row = $res->fetch_assoc()) {
    $students[] = $row;
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/stds1.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.75); border-radius: 10px; padding: 20px; ">

    <div class="d-flex justify-content-end align-items-center mb-4">
        <a href="warden_dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

<div class="container mt-4">
    <h2>Students List</h2>
    <?php if($message): ?>
        <div class="alert alert-success"><?= $message; ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Image</th>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Room</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($students as $s): ?>
            <tr>
                <td>
                    <?php
                        $img_path = '../uploads/images/' . $s['profile_pic'];
                        $img = (!empty($s['profile_pic']) && file_exists($img_path)) 
                               ? $img_path 
                               : '../Dashboard/images/default-profile.png';
                    ?>
                    <img src="<?= $img; ?>" width="40" height="40" class="rounded-circle">
                </td>
                <td><?= $s['id']; ?></td>
                <td><?= htmlspecialchars($s['full_name']); ?></td>
                <td><?= htmlspecialchars($s['username']); ?></td>
                <td><?= htmlspecialchars($s['email']); ?></td>
                <td><?= $s['room_number'] ?: 'N/A'; ?></td>
                <td><?= ucfirst($s['status']); ?></td>
                <td>
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#studentModal<?= $s['id']; ?>">View</button>
                    <?php if($s['status']=='active'): ?>
                        <a href="?action=deactivate&id=<?= $s['id']; ?>" class="btn btn-sm btn-warning">Deactivate</a>
                    <?php else: ?>
                        <a href="?action=activate&id=<?= $s['id']; ?>" class="btn btn-sm btn-success">Activate</a>
                    <?php endif; ?>
                </td>
            </tr>

            <!-- Modal -->
            <div class="modal fade" id="studentModal<?= $s['id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5><?= htmlspecialchars($s['full_name']); ?> Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="<?= $img; ?>" width="100" height="100" class="rounded-circle mb-2">
                            <p><strong>Username:</strong> <?= htmlspecialchars($s['username']); ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($s['email']); ?></p>
                            <p><strong>Phone:</strong> <?= $s['phone'] ?: 'N/A'; ?></p>
                            <p><strong>Room:</strong> <?= $s['room_number'] ?: 'Not Assigned'; ?></p>
                            <p><strong>Status:</strong> <?= ucfirst($s['status']); ?></p>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
