<?php
// warden/assign_room.php

require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isWarden()) { header("Location: ../login.php"); exit(); }

$message = '';
$error = '';

// Assign room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assign_room'])) {
    $student_id = (int)$_POST['student_id'];
    $room_id = (int)$_POST['room_id'];

    // Check active allocation
    $check = $conn->query("SELECT id FROM room_allocations WHERE student_id=$student_id AND status='active'");
    if ($check->num_rows > 0) { $error = "Student already has an active room!"; }
    else {
        $room = $conn->query("SELECT capacity, current_occupancy FROM rooms WHERE id=$room_id")->fetch_assoc();
        if ($room['current_occupancy'] >= $room['capacity']) { $error = "Room is full!"; }
        else {
            $conn->query("INSERT INTO room_allocations (student_id, room_id, allocated_date, status) VALUES ($student_id, $room_id, NOW(), 'active')");
            $conn->query("UPDATE rooms SET current_occupancy = current_occupancy+1, status = CASE WHEN current_occupancy+1 >= capacity THEN 'occupied' ELSE 'available' END WHERE id=$room_id");
            $message = "Room assigned successfully!";
        }
    }
}

// Release room
if (isset($_GET['action'], $_GET['id']) && $_GET['action']=='release') {
    $id = (int)$_GET['id'];
    $room_id = $conn->query("SELECT room_id FROM room_allocations WHERE id=$id")->fetch_assoc()['room_id'];
    $conn->query("UPDATE room_allocations SET status='released', released_date=NOW() WHERE id=$id");
    $conn->query("UPDATE rooms SET current_occupancy=current_occupancy-1, status=CASE WHEN current_occupancy-1<=0 THEN 'available' ELSE 'occupied' END WHERE id=$room_id");
    $message = "Room released successfully!";
}

// Get students without active room
$students = [];
$res = $conn->query("SELECT * FROM users WHERE role='student' AND status='active' AND NOT EXISTS (SELECT 1 FROM room_allocations ra WHERE ra.student_id = users.id AND ra.status='active')");
while ($row = $res->fetch_assoc()) { $students[] = $row; }

// Get rooms
$rooms = [];
$res = $conn->query("SELECT * FROM rooms WHERE status='available' OR status='occupied'");
while ($row = $res->fetch_assoc()) { $rooms[] = $row; }

// Get allocations with student profile pics
$allocations = [];
$res = $conn->query("SELECT ra.*, u.full_name, u.username, u.profile_pic, r.room_number FROM room_allocations ra JOIN users u ON ra.student_id=u.id JOIN rooms r ON ra.room_id=r.id WHERE ra.status='active' ORDER BY r.room_number");
while ($row = $res->fetch_assoc()) { $allocations[] = $row; }
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/hos6.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.75); border-radius: 10px; padding: 20px; ">

    <div class="d-flex justify-content-end align-items-center mb-4">
        <a href="warden_dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

<div class="container mt-4">
    <h2>Room Assign</h2>
    <?php if($message): ?><div class="alert alert-success"><?= $message; ?></div><?php endif; ?>
    <?php if($error): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>

    <div class="row mt-4">
        <!-- Assign Room Form -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white"><h5>Assign Room to Student</h5></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Student</label>
                            <select class="form-select" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php foreach($students as $s): ?>
                                    <option value="<?= $s['id']; ?>"><?= $s['full_name']; ?> (<?= $s['username']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Room</label>
                            <select class="form-select" name="room_id" required>
                                <option value="">Select Room</option>
                                <?php foreach($rooms as $r): ?>
                                    <option value="<?= $r['id']; ?>" <?= $r['current_occupancy'] >= $r['capacity'] ? 'disabled':''; ?>>
                                        Room <?= $r['room_number']; ?> (<?= ucfirst($r['type']); ?> - <?= $r['current_occupancy']; ?>/<?= $r['capacity']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-grid"><button type="submit" name="assign_room" class="btn btn-primary">Assign Room</button></div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Current Allocations -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white"><h5>Current Allocations</h5></div>
                <div class="card-body">
                    <?php if(empty($allocations)): ?>
                        <div class="alert alert-info">No active room allocations.</div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Room</th>
                                        <th>Profile</th>
                                        <th>Allocated Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($allocations as $a): ?>
                                        <tr>
                                            <td><?= $a['full_name']; ?></td>
                                            <td><?= $a['room_number']; ?></td>
                                            <td>
                                                <?php $img = !empty($a['profile_pic']) ? '../uploads/images/'.$a['profile_pic'] : '../images/default-profile.png'; ?>
                                                <img src="<?= $img; ?>" width="50" class="rounded-circle">
                                            </td>
                                            <td><?= date('M d, Y', strtotime($a['allocated_date'])); ?></td>
                                            <td>
                                                <a href="?action=release&id=<?= $a['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Release room?')">Release</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
