<?php
require_once 'includes/session.php';

// Redirect to appropriate dashboard if already logged in
redirectBasedOnRole();
?>

<?php include 'includes/header.php'; ?>

<body style="background: url('uploads/images/index3.jpg') no-repeat center center fixed; background-size: cover;">

<!-- Full height center alignment -->
<div class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="container" 
         style="background: rgba(255,255,255,0.45); border-radius: 10px; padding: 40px; max-width: 900px;">

        <div class="text-center mb-4">
            <h1 class="display-4 fw-bold" style="color: #020202ff;">🏨 Hostel Management System</h1>
        </div>

        <!-- Cards Row -->
        <style>
            .dashboard-card {
                background: rgba(0, 0, 0, 0.7);
                border-radius: 15px;
                transition: transform 0.3s;
                color: white; /* All text inside white */
            }
            .dashboard-card:hover {
                transform: scale(1.05);
            }
            .dashboard-card i {
                margin-bottom: 15px;
            }
        </style>

        <div class="row justify-content-center mt-4">
            <!-- Student Management -->
            <div class="col-md-4 mb-4">
                <div class="card bg-dark text-white text-center dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x" style="color: #0d6efd;"></i>
                        <h5 class="card-title">Student</h5>
                        <p>Manage student profiles</p>
                    </div>
                </div>
            </div>

            <!-- Room Allocation -->
            <div class="col-md-4 mb-4">
                <div class="card bg-dark text-white text-center dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-bed fa-3x" style="color: #28a745;"></i>
                        <h5 class="card-title">Rooms</h5>
                        <p>Assign and manage rooms</p>
                    </div>
                </div>
            </div>

            <!-- Fee Management -->
            <div class="col-md-4 mb-4">
                <div class="card bg-dark text-white text-center dashboard-card">
                    <div class="card-body">
                        <i class="fas fa-money-bill-wave fa-3x" style="color: #ffc107;"></i>
                        <h5 class="card-title">Fees</h5>
                        <p>Track and manage payments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="text-center mt-4">
            <a href="login.php" 
               class="btn btn-lg me-3" 
               style="background: #0d6efd; border: none; color: white; border-radius: 30px; padding: 10px 30px;">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="register.php" 
               class="btn btn-lg" 
               style="background: transparent; border: 2px solid #0d6efd; color: #0d6efd; border-radius: 30px; padding: 10px 30px;">
                <i class="fas fa-user-plus"></i> Register
            </a>
        </div>
    </div>
</div>

</body>

