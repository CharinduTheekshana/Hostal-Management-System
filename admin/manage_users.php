<?php
require_once '../includes/session.php';
require_once '../includes/db.php'; // this provides $conn

redirectIfNotLoggedIn();
if (!isAdmin()) {
    header("Location: ../login.php");
    exit();
}

$message = "";

// Handle user actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    
    if ($_GET['action'] == 'delete') {
        $stmt = $conn->prepare("UPDATE users SET status = 'inactive' WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $message = "User deactivated successfully!";
    } elseif ($_GET['action'] == 'activate') {
        $stmt = $conn->prepare("UPDATE users SET status = 'active' WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $message = "User activated successfully!";
    }
}

// Get all users
$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/user3.jpg') no-repeat center center fixed; background-size: cover; padding-top:1px;">
<div class="container" style="background: rgba(255,255,255,0.75); border-radius: 10px; padding: 20px; margin-top:56px;">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Users</h2>

        <a href="admin_dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= $message; ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id']; ?></td>
                            <td><?= htmlspecialchars($user['username']); ?></td>
                            <td><?= htmlspecialchars($user['full_name']); ?></td>
                            <td><?= htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge bg-<?= $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'warden' ? 'warning' : 'info'); ?>">
                                    <?= ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= $user['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                    <?= ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td><?= date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="manage_users.php?action=edit&id=<?= $user['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($user['status'] == 'active'): ?>
                                        <a href="manage_users.php?action=delete&id=<?= $user['id']; ?>" class="btn btn-sm btn-warning">
                                            <i class="fas fa-ban"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="manage_users.php?action=activate&id=<?= $user['id']; ?>" class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($users)) echo "<tr><td colspan='8' class='text-center'>No users found</td></tr>"; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
