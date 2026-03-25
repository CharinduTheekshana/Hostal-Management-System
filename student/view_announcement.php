<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isStudent()) {
    header("Location: ../login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

// Handle marking as read
if (isset($_GET['mark_as_read'])) {
    if ($_GET['mark_as_read'] == 'all') {
        // Mark all announcements as read
        $announcements_result = $conn->query("SELECT id FROM announcements");
        while ($announcement = $announcements_result->fetch_assoc()) {
            $announcement_id = $announcement['id'];
            $check_sql = "SELECT id FROM announcement_reads WHERE announcement_id = $announcement_id AND student_id = $student_id";
            $check_result = $conn->query($check_sql);
            
            if ($check_result->num_rows == 0) {
                $insert_sql = "INSERT INTO announcement_reads (announcement_id, student_id) VALUES ($announcement_id, $student_id)";
                $conn->query($insert_sql);
            }
        }
        $message = "All announcements marked as read!";
    } elseif (is_numeric($_GET['mark_as_read'])) {
        // Mark specific announcement as read
        $announcement_id = $_GET['mark_as_read'];
        $check_sql = "SELECT id FROM announcement_reads WHERE announcement_id = $announcement_id AND student_id = $student_id";
        $check_result = $conn->query($check_sql);
        
        if ($check_result->num_rows == 0) {
            $insert_sql = "INSERT INTO announcement_reads (announcement_id, student_id) VALUES ($announcement_id, $student_id)";
            $conn->query($insert_sql);
        }
    }
}

// Get all announcements with read status
$announcements = $conn->query("SELECT a.*, u.full_name, 
                              (SELECT COUNT(*) FROM announcement_reads ar 
                               WHERE ar.announcement_id = a.id AND ar.student_id = $student_id) as is_read
                              FROM announcements a 
                              JOIN users u ON a.created_by = u.id 
                              ORDER BY a.created_at DESC");

// Count unread announcements
$unread_result = $conn->query("SELECT COUNT(*) as unread_count 
                              FROM announcements a 
                              LEFT JOIN announcement_reads ar ON a.id = ar.announcement_id AND ar.student_id = $student_id
                              WHERE ar.id IS NULL");
$unread_data = $unread_result->fetch_assoc();
$unread_count = $unread_data['unread_count'];
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<!-- <body style="background: url('../uploads/images/pro1.jpg') no-repeat center center fixed; background-size: cover;"> -->
<div class="container mt-4" style="background: rgba(255,255,255,0.65); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fas fa-bullhorn"></i> Announcements
            <?php if ($unread_count > 0): ?>
                <span class="badge bg-danger ms-2"><?php echo $unread_count; ?> new</span>
            <?php endif; ?>
        </h2>
        <div>
            <?php if ($unread_count > 0): ?>
                <a href="view_announcement.php?mark_as_read=all" class="btn btn-outline-primary btn-sm me-2">
                    <i class="fas fa-check-double"></i> Mark all as read
                </a>
            <?php endif; ?>
            <a href="student_dashboard.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <?php if (isset($message)): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($announcements->num_rows == 0): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                <h4>No Announcements Yet</h4>
                <p class="text-muted">There are no announcements at this time. Check back later for updates.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-12">
                <?php while($announcement = $announcements->fetch_assoc()): 
                    $is_read = $announcement['is_read'] > 0;
                    $days_ago = floor((time() - strtotime($announcement['created_at'])) / (60 * 60 * 24));
                ?>
                <div class="card mb-4 announcement-card <?php echo !$is_read ? 'border-primary' : ''; ?>">
                    <div class="card-header d-flex justify-content-between align-items-center <?php echo !$is_read ? 'bg-info text-black' : 'bg-light'; ?>">
                        <h5 class="card-title mb-0">
                            <?php if (!$is_read): ?>
                                <span class="badge bg-danger me-2">NEW</span>
                            <?php endif; ?>
                            <?php echo $announcement['title']; ?>
                        </h5>
                        <div>
                            <?php if (!$is_read): ?>
                                <a href="view_announcement.php?mark_as_read=<?php echo $announcement['id']; ?>" class="btn btn-sm btn-outline-light me-2">
                                    <i class="fas fa-check"></i> Mark as read
                                </a>
                            <?php endif; ?>
                            <span class="badge bg-secondary">
                                <?php 
                                if ($days_ago == 0) echo 'Today';
                                elseif ($days_ago == 1) echo 'Yesterday';
                                else echo $days_ago . ' days ago';
                                ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="announcement-content">
                            <?php echo nl2br(htmlspecialchars($announcement['content'])); ?>
                        </div>
                    </div>
                    <div class="card-footer text-muted d-flex justify-content-between">
                        <small>
                            <i class="fas fa-user"></i> Posted by: <?php echo $announcement['full_name']; ?>
                        </small>
                        <small>
                            <i class="fas fa-clock"></i> <?php echo date('M d, Y \a\t h:i A', strtotime($announcement['created_at'])); ?>
                        </small>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <!-- Pagination -->
        <nav aria-label="Announcements pagination">
            <ul class="pagination justify-content-center">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>


<?php include '../includes/footer.php'; ?>