<?php
if (!isLoggedIn() || !isWarden()) {
    return;
}
?>

<!-- Add CSS inline or in main CSS file -->
<style>
  body {
      padding-top: 30px; /* Adjust according to navbar height */
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-black fixed-top">
    <div class="container">
        <a class="navbar-brand" href="warden_dashboard.php">
            <i class="fas fa-hotel"></i> Hostel Management System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#wardenNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="wardenNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="warden_dashboard.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_students.php">Students</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="assign_room.php">Assign Rooms</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_fees.php">Fees</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_complaints.php">Complaints</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="announcements.php">Announcements</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_leave.php">View Leave</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_alert.php">Emergency Alert</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">Profile</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
