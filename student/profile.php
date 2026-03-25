<?php
// student/profile.php

require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$message = "";
$error = "";

// Get student details
$sql = "SELECT * FROM users WHERE id = $student_id";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

// Get room allocation
$room_query = $conn->query("
    SELECT r.room_number, r.type, r.floor 
    FROM room_allocations ra 
    JOIN rooms r ON ra.room_id = r.id 
    WHERE ra.student_id = $student_id AND ra.status = 'active'
");
$room = $room_query->fetch_assoc();

// Update profile info
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    $update_sql = "UPDATE users SET full_name='$full_name', email='$email', phone='$phone' WHERE id=$student_id";
    if ($conn->query($update_sql)) {
        $_SESSION['full_name'] = $full_name;
        $message = "Profile updated successfully!";
        $result = $conn->query($sql);
        $student = $result->fetch_assoc();
    } else {
        $error = "Error updating profile: " . $conn->error;
    }
}

// Upload profile image
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_image'])) {
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "../uploads/images/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ["jpg","jpeg","png","gif"];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
                $img_sql = "UPDATE users SET profile_pic='$file_name' WHERE id=$student_id";
                if ($conn->query($img_sql)) {
                    $message = "Profile picture updated!";
                    $student['profile_pic'] = $file_name; // **update immediately**
                } else {
                    $error = "Error saving image!";
                }
            } else {
                $error = "Failed to upload image!";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, GIF allowed!";
        }
    }
}

// Change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (password_verify($current_password, $student['password'])) {
        if ($new_password === $confirm_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE users SET password='$hashed_password' WHERE id=$student_id";
            if ($conn->query($update_sql)) {
                $message = "Password changed successfully!";
            } else {
                $error = "Error changing password: " . $conn->error;
            }
        } else {
            $error = "New passwords do not match!";
        }
    } else {
        $error = "Current password is incorrect!";
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/pro2.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.65); border-radius: 10px; padding: 20px; ">


<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Profile</h2>
        <a href="student_dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if ($message): ?><div class="alert alert-success"><?= $message; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>

    <div class="row">
        <!-- Left Column: Profile + Room -->
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-header bg-primary text-white"><h5>Profile Information</h5></div>
                <div class="card-body">
                    <!-- Profile Pic Upload -->
                    <form method="POST" enctype="multipart/form-data" class="position-relative d-inline-block">
                        <img src="<?= !empty($student['profile_pic']) 
                                     ? '../uploads/images/'.$student['profile_pic'].'?t='.time() 
                                     : '../images/default-profile.png'; ?>" 
                             class="rounded-circle mb-2" width="150" height="150">
                        <label for="profile_pic" class="position-absolute bottom-0 end-0 bg-primary rounded-circle p-2" style="cursor:pointer;">
                            <i class="fas fa-camera text-white"></i>
                        </label>
                        <input type="file" name="profile_pic" id="profile_pic" class="d-none" accept="image/*" onchange="this.form.submit()" />
                        <input type="hidden" name="upload_image" value="1">
                    </form>
                    <h4><?= htmlspecialchars($student['full_name']); ?></h4>
                    <p class="text-muted">@<?= htmlspecialchars($student['username']); ?></p>
                    <p><span class="badge bg-info"><i class="fas fa-user-graduate"></i> Student</span></p>
                    <p class="text-muted">Member since: <?= date('M d, Y', strtotime($student['created_at'])); ?></p>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header bg-info text-white"><h5>Room Information</h5></div>
                <div class="card-body">
                    <?php if ($room): ?>
                        <div class="text-center mb-3"><i class="fas fa-bed fa-2x text-primary"></i>
                            <h5 class="mt-2">Room <?= $room['room_number']; ?></h5>
                        </div>
                        <div class="d-flex justify-content-between mb-2"><span>Type:</span><strong><?= ucfirst($room['type']); ?></strong></div>
                        <div class="d-flex justify-content-between mb-2"><span>Floor:</span><strong><?= $room['floor']; ?></strong></div>
                    <?php else: ?>
                        <div class="alert alert-warning text-center"><i class="fas fa-exclamation-triangle"></i><br>No room allocated yet</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Edit + Password -->
        <div class="col-md-8">
            <!-- Edit Profile -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white"><h5>Edit Profile Information</h5></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Full Name</label>
                                <input type="text" class="form-control" name="full_name" value="<?= htmlspecialchars($student['full_name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3"><label>Username</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($student['username']); ?>" disabled>
                                <small class="text-muted">Username cannot be changed</small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3"><label>Email</label>
                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($student['email']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3"><label>Phone</label>
                                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($student['phone']); ?>">
                            </div>
                        </div>
                        <div class="d-grid"><button type="submit" name="update_profile" class="btn btn-primary"><i class="fas fa-save"></i> Update Profile</button></div>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card mb-4">
                <div class="card-header bg-warning text-white"><h5>Change Password</h5></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3"><label>Current Password</label><input type="password" name="current_password" class="form-control" required></div>
                        <div class="mb-3"><label>New Password</label><input type="password" name="new_password" class="form-control" required></div>
                        <div class="mb-3"><label>Confirm New Password</label><input type="password" name="confirm_password" class="form-control" required></div>
                        <div class="d-grid"><button type="submit" name="change_password" class="btn btn-warning"><i class="fas fa-key"></i> Change Password</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
