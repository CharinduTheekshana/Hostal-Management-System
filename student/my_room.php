<?php 
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$room_query = $conn->query("
    SELECT r.*, ra.allocated_date, ra.status AS allocation_status
    FROM room_allocations ra
    JOIN rooms r ON ra.room_id = r.id
    WHERE ra.student_id = $student_id AND ra.status = 'active'
");

$room = $room_query->fetch_assoc();

$roommates = [];
if ($room) {
    $room_id = $room['id'];
    $roommates_query = $conn->query("
        SELECT u.*
        FROM room_allocations ra
        JOIN users u ON ra.student_id = u.id
        WHERE ra.room_id = $room_id AND ra.status = 'active' AND ra.student_id != $student_id
    ");

    while($roommate = $roommates_query->fetch_assoc()) {
        $roommates[] = $roommate;
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/Hos_4.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.85); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Room</h2>
        <a href="student_dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if (!$room): ?>
        <div class="alert alert-info mt-4">
            <h4>No Room Allocated</h4>
            <p>You haven't been allocated a room yet. Please contact the hostel warden.</p>
        </div>
    <?php else: ?>
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5>Room Details</h5>
                    </div>
                    <div class="card-body text-center">
                        <?php if (!empty($room['image']) && file_exists('../uploads/rooms/' . $room['image'])): ?>
                            <img src="../uploads/rooms/<?= $room['image']; ?>" class="img-fluid rounded" style="max-width:400px; height:auto;">
                        <?php else: ?>
                            <img src="../Dashboard/images/room-placeholder.jpg" class="img-fluid rounded" style="max-width:400px; height:auto;">
                        <?php endif; ?>

                        <table class="table table-bordered mt-3">
                            <tr><th>Room Number</th><td><?= htmlspecialchars($room['room_number']); ?></td></tr>
                            <!-- <tr><th>Type</th><td><?= ucfirst(htmlspecialchars($room['type'])); ?></td></tr> -->
                            <tr><th>Floor</th><td><?= htmlspecialchars($room['floor']); ?></td></tr>
                            <tr><th>Capacity</th><td><?= $room['capacity']; ?> persons</td></tr>
                            <tr><th>Current Occupancy</th><td><?= $room['current_occupancy']; ?>/<?= $room['capacity']; ?></td></tr>
                            <tr><th>Allocated Date</th><td><?= date('M d, Y', strtotime($room['allocated_date'])); ?></td></tr>
                            <tr><th>Status</th>
                                <td>
                                    <span class="badge bg-<?php
                                        echo $room['status'] == 'available' ? 'success' :
                                             ($room['status'] == 'occupied' ? 'primary' : 'warning');
                                    ?>">
                                        <?= ucfirst($room['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Roommates & Rules -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5>Roommates</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($roommates) == 0): ?>
                            <div class="alert alert-info">You don't have any roommates currently.</div>
                        <?php else: ?>
                            <?php foreach($roommates as $roommate): ?>
                                <div class="card mb-3">
                                    <div class="card-body d-flex align-items-center">
                                        <img src="../Dashboard/images/default-profile.png" class="rounded-circle me-3" width="50" height="50">
                                        <div>
                                            <h6><?= htmlspecialchars($roommate['full_name']); ?></h6>
                                            <p class="text-muted mb-0"><?= htmlspecialchars($roommate['username']); ?></p>
                                            <small class="text-muted"><?= htmlspecialchars($roommate['email']); ?></small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Room Rules -->
                <div class="card mt-4">
                    <div class="card-header bg-warning text-white">
                        <h5>Room Rules</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Keep your room clean and tidy</li>
                            <li class="list-group-item">No loud music after 10 PM</li>
                            <li class="list-group-item">Visitors allowed only in common areas</li>
                            <li class="list-group-item">Report any maintenance issues immediately</li>
                            <li class="list-group-item">No cooking in rooms</li>
                            <li class="list-group-item">Respect your roommates' privacy</li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
