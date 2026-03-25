<?php
require_once 'includes/session.php';
require_once 'includes/db.php'; // $conn (MySQLi)

// Redirect if already logged in
redirectBasedOnRole();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Email and password are required!";
    } else {

        // Query only by email
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin/admin_dashboard.php");
            } elseif ($user['role'] === 'warden') {
                header("Location: warden/warden_dashboard.php");
            } else {
                header("Location: student/student_dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid email or password!";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>



<!-- FULL PAGE BACKGROUND WITH INLINE CSS -->
<div style="
    background: url('uploads/images/bg_register.jpg') no-repeat center center fixed; /* <<< IMAGE PATH */
    background-size: cover;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    filter: brightness(0.75); /* <<< REDUCE BRIGHTNESS */
">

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
    
    <!-- LOGIN FORM (unchanged size) -->
    <div class="col-md-4">
        <div class="card" style="background-color: rgba(255, 255, 255, 0.85);"> <!-- semi-transparent form -->
            <div class="card-header bg-primary text-white text-center" style="background-color: rgba(0, 123, 255, 0.85);">
                <h4><i class="fas fa-sign-in-alt"></i> Login</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?= $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="register.php">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
