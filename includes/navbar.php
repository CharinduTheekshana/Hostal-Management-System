<?php
if (!isLoggedIn()) {
    return;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-hotel"></i> Hostel Management System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/admin_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/manage_users.php">Manage Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/manage_rooms.php">Manage Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/manage_fees.php">Manage Fees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/manage_complaints.php">Manage Complaints</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../admin/system_reports.php">Reports</a>
                    </li>
                <?php elseif (isWarden()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../warden/warden_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../warden/view_students.php">Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../warden/assign_room.php">Assign Rooms</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../warden/view_fees.php">Fees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../warden/view_complaints.php">Complaints</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../warden/announcements.php">Announcements</a>
                    </li>
                <?php elseif (isStudent()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="../student/student_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../student/my_room.php">My Room</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../student/my_fees.php">My Fees</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../student/my_complaint.php">My Complaints</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../student/profile.php">Profile</a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <!-- <li class="nav-item">
                    <a class="nav-link" href="../profile.php">
                        <i class="fas fa-user"></i> <?php echo $_SESSION['full_name']; ?>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>