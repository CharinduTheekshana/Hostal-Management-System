<?php
require_once 'includes/db.php'; // DB connection
require_once 'includes/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'];
    $username  = $_POST['username'];
    $email     = $_POST['email'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone     = $_POST['phone'];
    $role      = 'student'; // Automatically student

    // Check duplicate username
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "Username already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, password, phone, role) 
                                VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $full_name, $username, $email, $password, $phone, $role);
        if ($stmt->execute()) {
            // Registration success - redirect to login
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed! Please try again.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- FULL PAGE BACKGROUND WITH INLINE CSS -->
<div style="
    background: url('uploads/images/bg_register.jpg') no-repeat center center fixed; 
    background-size: cover;
    filter: brightness(0.75); 
    min-height: 100vh; 
    display: flex; 
    justify-content: center; 
    align-items: center;
    position: relative; /* Needed for absolute positioning of top-left text */
">

    <!-- TOP-LEFT TITLE -->
    <div style="
        position: absolute; 
        top: 20px; 
        left: 50%; 
        transform: translateX(-50%); /* truly center */
        color: black; 
        font-size: 48px; 
        font-weight: bold; 
        text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
        z-index: 10;
    ">
        Hostel Management System <!-- <<< Highlighted top-left title -->
    </div>

    <!-- FORM CONTAINER WITH MAX-WIDTH AND TRANSPARENCY -->
    <div style="width: 100%; max-width: 400px;"> <!-- Slightly smaller form -->
        <div class="card shadow" style="background-color: rgba(255, 255, 255, 0.85);">
            
            <!-- FORM HEADER -->
            <div class="card-header bg-success text-white text-center" style="background-color: rgba(40, 167, 69, 0.85);">
                <h4><i class="fas fa-user-plus"></i> Register</h4>
            </div>
            
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <!-- REGISTRATION FORM -->
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">Register</button>
                </form>
                
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>
            </div>

        </div>
    </div>
</div>
