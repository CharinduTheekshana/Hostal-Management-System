<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Student details
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc(); // fetch_assoc() → result eka array ekak vidyata

// Room allocation
$stmt = $conn->prepare("SELECT r.room_number, r.type, r.floor 
                        FROM room_allocations ra 
                        JOIN rooms r ON ra.room_id = r.id 
                        WHERE ra.student_id=? AND ra.status='active'");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$room = $result->fetch_assoc();

// Announcements
$announcements = [];
$result = $conn->query("SELECT a.*, u.full_name 
                        FROM announcements a 
                        JOIN users u ON a.created_by = u.id 
                        ORDER BY a.created_at DESC 
                        LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<!-- BODY STYLE FOR FULL BACKGROUND -->
<body style="background: url('../uploads/images/3.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.55); border-radius: 10px; padding: 20px; ">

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

<div class="dashboard-container">
    <div class="container">
        <h2 class="text-black">🎓 Student Dashboard</h2>
        <p class="text-black">Welcome Student, <strong><?= htmlspecialchars($student['full_name']); ?></strong>!</p>

        <div class="row mt-4">

            <!-- Room Details -->
            <div class="col-md-4 mb-4">
                <div class="card shadow card-transparent">
                    <div class="card-body text-center">
                        <h5 class="card-title"><b>🏠 Room Allocation</b></h5>
                        <?php if ($room): ?>
                            <p><strong>Room Number:</strong> <?= htmlspecialchars($room['room_number']); ?></p>
                            <p><strong>Type:</strong> <?= htmlspecialchars($room['type']); ?></p>
                            <p><strong>Floor:</strong> <?= htmlspecialchars($room['floor']); ?></p>
                        <?php else: ?>
                            <p>You have not been allocated a room yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Announcements -->
            <div class="col-md-4 mb-4">
                <div class="card shadow card-transparent">
                    <div class="card-body text-center">
                        <h5 class="card-title">📢 Latest Announcements</h5>
                        <?php if (!empty($announcements)): ?>
                            <ul class="list-unstyled">
                                <?php foreach ($announcements as $a): ?>
                                    <li class="mb-2">
                                        <strong><?= htmlspecialchars($a['title']); ?></strong><br>
                                        <?= htmlspecialchars($a['content']); ?><br>
                                        <small class="text-light">By <?= htmlspecialchars($a['full_name']); ?> on <?= date("M d, Y", strtotime($a['created_at'])); ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p>No announcements available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Rules -->
            <div class="col-md-4 mb-4">
                <div class="card shadow card-transparent">
                    <div class="card-body text-center">
                        <h5 class="card-title">📜 Rules & Regulations</h5>
                        <p>Quiet hours: 10 PM - 6 AM.<br>
                        No outside visitors after  PM.<br>
                        Keep your rooms and common areas clean.</p>
                    </div>
                </div>
            </div>

            <!-- Emergency Contacts -->
            <div class="col-md-4 mb-4">
                <div class="card shadow card-transparent">
                    <div class="card-body text-center">
                        <h5 class="card-title">🚨 Emergency Contacts</h5>
                        <p><strong>Warden:</strong> 0771234567<br>
                           <strong>Security:</strong> 0769876543<br>
                           <strong>Maintenance:</strong> 0711122334</p>
                    </div>
                </div>
            </div>

            <!-- Meal Schedule -->
            <div class="col-md-4 mb-4">
                <div class="card shadow card-transparent">
                    <div class="card-body text-center">
                        <h5 class="card-title">🍴 Meal Schedule</h5>
                        <p><strong>Breakfast:</strong> 7:00 AM - 8:30 AM<br>
                           <strong>Lunch:</strong> 12:00 PM - 1:30 PM<br>
                           <strong>Dinner:</strong> 7:00 PM - 8:30 PM</p>
                    </div>
                </div>
            </div>

            <!-- Maintenance Updates -->
            <div class="col-md-4 mb-4">
                <div class="card shadow card-transparent">
                    <div class="card-body text-center">
                        <h5 class="card-title">🔧 Maintenance Updates</h5>
                        <p>✔ Tap in Block B repaired.<br>
                           ✔ Lights replaced in Study Hall.<br>
                           ⏳ Water tank cleaning scheduled.</p>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-md-4 mb-4">
                <div class="card shadow card-transparent">
                    <div class="card-body text-center">
                        <h5 class="card-title">📂 Quick Links</h5>
                        <a href="my_room.php">📜 Hostel Rules</a><br>
                        <a href="leave.php" >📝 Leave Form</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
