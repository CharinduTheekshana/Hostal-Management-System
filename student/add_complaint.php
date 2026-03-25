<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Add new complaint
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    
    $sql = "INSERT INTO complaints (student_id, title, description) 
            VALUES ($student_id, '$title', '$description')";
    
    if ($conn->query($sql)) {
        $success = "Complaint submitted successfully!";
    } else {
        $error = "Error submitting complaint: " . $conn->error;
    }
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/com1.jpeg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.85); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Student Profile</h2>
        <a href="my_complaint.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to My Complaints
        </a>
    </div>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4><i class="fas fa-exclamation-circle"></i> Add New Complaint</h4>
                </div>
                <div class="card-body">
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="title" class="form-label">Complaint Title</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Complaint Description</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Submit Complaint</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-lightbulb"></i> Tips for Effective Complaints</h5>
                </div>
                <div class="card-body">
                    <ul>
                        <li>Be specific about the issue you're facing</li>
                        <li>Include relevant details like room number, time of issue, etc.</li>
                        <li>Be respectful in your language</li>
                        <li>Check if your complaint has already been submitted</li>
                        <li>Allow reasonable time for resolution</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>