<?php
if (!isLoggedIn() || !isStudent()) {
    return;
}
?>

<!-- Add CSS inline or in your main CSS file -->
<style>
  body {
      padding-top: 30px; /* adjust to navbar height */
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="student_dashboard.php">
            <i class="fas fa-hotel"></i> Hostel Management System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#studentNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="studentNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="student_dashboard.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="my_room.php">My Room</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="my_fees.php">My Fees</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="my_complaint.php">Complaints</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_announcement.php">View Announcement</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="leave.php">Leave Form</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">Profile</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="view_warden.php">View Warden</a> 
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
