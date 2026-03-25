<?php
// warden/warden_dashboard.php

require_once '../includes/session.php';
require_once '../includes/db.php'; // Make sure this file creates $conn (MySQLi)

redirectIfNotLoggedIn();
if (!isWarden()) {
    header("Location: ../login.php");
    exit();
}

// --- Get counts for dashboard ---
$students_count = $conn->query("SELECT COUNT(*) FROM users WHERE role='student' AND status='active'")->fetch_row()[0];
$rooms_count = $conn->query("SELECT COUNT(*) FROM rooms")->fetch_row()[0];
$available_rooms = $conn->query("SELECT COUNT(*) FROM rooms WHERE status='available'")->fetch_row()[0];
$pending_complaints = $conn->query("SELECT COUNT(*) FROM complaints WHERE status='pending'")->fetch_row()[0];

// --- Get recent complaints ---
$recent_complaints = [];
$result = $conn->query("SELECT c.*, u.full_name 
                        FROM complaints c 
                        JOIN users u ON c.student_id = u.id 
                        ORDER BY c.created_at DESC 
                        LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_complaints[] = $row;
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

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

<body style="background: url('../uploads/images/wd1.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.45); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <h2>Warden Dashboard</h2>
    
    <div class="row mt-4">
        <!-- Students -->
        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Students</h5>
                        <h2><?php echo $students_count; ?></h2>
                    </div>
                    <i class="fas fa-users fa-3x"></i>
                </div>
                <a href="view_students.php" class="text-white card-footer d-block text-center">View Details <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Total Rooms -->
        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Total Rooms</h5>
                        <h2><?php echo $rooms_count; ?></h2>
                    </div>
                    <i class="fas fa-bed fa-3x"></i>
                </div>
                <a href="assign_room.php" class="text-white card-footer d-block text-center">View Details <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Available Rooms -->
        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Available Rooms</h5>
                        <h2><?php echo $available_rooms; ?></h2>
                    </div>
                    <i class="fas fa-door-open fa-3x"></i>
                </div>
                <a href="assign_room.php" class="text-white card-footer d-block text-center">View Details <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <!-- Pending Complaints -->
        <div class="col-md-3 mb-4">
            <div class="card bg-dark text-white">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Pending Complaints</h5>
                        <h2><?php echo $pending_complaints; ?></h2>
                    </div>
                    <i class="fas fa-exclamation-circle fa-3x"></i>
                </div>
                <a href="view_complaints.php" class="text-white card-footer d-block text-center">View Details <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Recent Complaints Table -->
    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Complaints</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_complaints as $complaint): ?>
                                <tr>
                                    <td><?php echo $complaint['full_name']; ?></td>
                                    <td><?php echo $complaint['title']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $complaint['status']=='pending'?'warning':($complaint['status']=='in_progress'?'info':'success');
                                        ?>">
                                            <?php echo ucfirst(str_replace('_',' ',$complaint['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($complaint['created_at'])); ?></td>
                                    <td>
                                        <a href="view_complaints.php?action=view&id=<?php echo $complaint['id']; ?>" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body d-grid gap-2">
                    <a href="view_students.php" class="btn btn-dark"><i class="fas fa-users"></i> View Students</a>
                    <a href="assign_room.php" class="btn btn-dark"><i class="fas fa-bed"></i> Assign Rooms</a>
                    <a href="view_fees.php" class="btn btn-dark"><i class="fas fa-money-bill"></i> View Fees</a>
                    <a href="view_complaints.php" class="btn btn-dark"><i class="fas fa-exclamation-circle"></i> View Complaints</a>
                    <a href="announcements.php" class="btn btn-dark"><i class="fas fa-bullhorn"></i> Announcements</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
