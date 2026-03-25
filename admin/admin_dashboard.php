<?php
require_once '../includes/session.php'; //login sessions handle karanawa
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isAdmin()) {
    header("Location: ../login.php");
    exit();
}

// Get counts for dashboard using MySQLi
$users_count = $conn->query("SELECT COUNT(*) AS count FROM users")->fetch_assoc()['count'];
$rooms_count = $conn->query("SELECT COUNT(*) AS count FROM rooms")->fetch_assoc()['count'];
$pending_fees = $conn->query("SELECT COUNT(*) AS count FROM fees WHERE status = 'pending'")->fetch_assoc()['count'];
$pending_complaints = $conn->query("SELECT COUNT(*) AS count FROM complaints WHERE status = 'pending'")->fetch_assoc()['count'];

// Get recent complaints
$recent_complaints_result = $conn->query("SELECT c.*, u.full_name 
                                          FROM complaints c 
                                          JOIN users u ON c.student_id = u.id 
                                          ORDER BY c.created_at DESC 
                                          LIMIT 5");

$recent_complaints = [];
if ($recent_complaints_result) {
    while ($row = $recent_complaints_result->fetch_assoc()) {
        $recent_complaints[] = $row;
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/ad3.jpg') no-repeat center center fixed; background-size: cover; padding-top:1px;">
<div class="container" style="background: rgba(255,255,255,0.65); border-radius: 10px; padding: 20px; margin-top:56px;">

<div class="container mt-4">
    <h2>Admin Dashboard</h2>
    
    <div class="row mt-4">
        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Users</h5>
                        <h2><?= $users_count; ?></h2>
                    </div>
                    <i class="fas fa-users fa-3x"></i>
                </div>
                <a href="manage_users.php" class="text-white d-block text-end mt-2">View Details <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Rooms</h5>
                        <h2><?= $rooms_count; ?></h2>
                    </div>
                    <i class="fas fa-bed fa-3x"></i>
                </div>
                <a href="manage_rooms.php" class="text-white d-block text-end mt-2">View Details <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Pending Fees</h5>
                        <h2><?= $pending_fees; ?></h2>
                    </div>
                    <i class="fas fa-money-bill-wave fa-3x"></i>
                </div>
                <a href="manage_fees.php" class="text-white d-block text-end mt-2">View Details <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Pending Complaints</h5>
                        <h2><?= $pending_complaints; ?></h2>
                    </div>
                    <i class="fas fa-exclamation-circle fa-3x"></i>
                </div>
                <a href="manage_complaints.php" class="text-white d-block text-end mt-2">View Details <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Complaints</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_complaints as $complaint): ?>
                                <tr>
                                    <td><?= $complaint['full_name']; ?></td>
                                    <td><?= $complaint['title']; ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $complaint['status'] == 'pending' ? 'warning' : 
                                            ($complaint['status'] == 'in_progress' ? 'info' : 'success'); 
                                        ?>">
                                            <?= ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($complaint['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($recent_complaints)) echo "<tr><td colspan='4' class='text-center'>No complaints found</td></tr>"; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="manage_users.php" class="btn btn-dark mb-2"><i class="fas fa-users"></i> Manage Users</a>
                    <a href="manage_rooms.php" class="btn btn-dark mb-2"><i class="fas fa-bed"></i> Manage Rooms</a>
                    <a href="manage_fees.php" class="btn btn-dark mb-2"><i class="fas fa-money-bill"></i> Manage Fees</a>
                    <a href="manage_complaints.php" class="btn btn-dark mb-2"><i class="fas fa-exclamation-circle"></i> Manage Complaints</a>
                    <a href="profile.php" class="btn btn-dark"><i class="fas fa-user"></i> Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
