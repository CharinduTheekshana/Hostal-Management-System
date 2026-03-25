<?php
require_once '../includes/session.php';
require_once '../includes/db.php';

redirectIfNotLoggedIn();
if (!isWarden()) {
    header("Location: ../login.php");
    exit();
}

$warden_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Add new announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_announcement'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    
    $sql = "INSERT INTO announcements (title, content, created_by) 
            VALUES ('$title', '$content', $warden_id)";
    
    if ($conn->query($sql)) {
        $message = "Announcement published successfully!";
    } else {
        $error = "Error publishing announcement: " . $conn->error;
    }
}

// Edit announcement
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_announcement'])) {
    $id = (int)$_POST['announcement_id'];
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);

    $sql = "UPDATE announcements SET title='$title', content='$content' WHERE id=$id";
    if ($conn->query($sql)) {
        $message = "Announcement updated successfully!";
    } else {
        $error = "Error updating announcement: " . $conn->error;
    }
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $announcement_id = (int)$_GET['id'];
    $sql = "DELETE FROM announcements WHERE id = $announcement_id";
    if ($conn->query($sql)) {
        $message = "Announcement deleted successfully!";
    } else {
        $error = "Error deleting announcement: " . $conn->error;
    }
}

// Get all announcements
$announcements = $conn->query("SELECT a.*, u.full_name 
                              FROM announcements a 
                              JOIN users u ON a.created_by = u.id 
                              ORDER BY a.created_at DESC");
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/ann.jpg') no-repeat center center fixed; background-size: cover;">
<div class="container mt-4" style="background: rgba(255,255,255,0.45); border-radius: 10px; padding: 20px; ">

<div class="container mt-4">
    <div class="d-flex justify-content-end align-items-center mb-4">
        <a href="warden_dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Announcements</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAnnouncementModal">
            <i class="fas fa-plus"></i> New Announcement
        </button>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <div class="row">
        <?php if ($announcements->num_rows == 0): ?>
            <div class="col-12">
                <div class="alert alert-info">
                    No announcements found. Create your first announcement!
                </div>
            </div>
        <?php else: ?>
            <?php while($announcement = $announcements->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white d-flex justify-content-between">
                        <h5 class="card-title mb-0"><?= htmlspecialchars($announcement['title']); ?></h5>
                        <div>
                            <button class="btn btn-sm btn-light edit-btn" 
                                data-id="<?= $announcement['id']; ?>" 
                                data-title="<?= htmlspecialchars($announcement['title']); ?>" 
                                data-content="<?= htmlspecialchars($announcement['content']); ?>" 
                                data-bs-toggle="modal" data-bs-target="#editAnnouncementModal">
                                <i class="fas fa-edit"></i>
                            </button>
                            <a href="announcements.php?action=delete&id=<?= $announcement['id']; ?>" class="btn btn-sm btn-light" onclick="return confirm('Are you sure you want to delete this announcement?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="card-text"><?= nl2br($announcement['content']); ?></p>
                    </div>
                    <div class="card-footer text-muted">
                        <div class="d-flex justify-content-between">
                            <small>Posted by: <?= $announcement['full_name']; ?></small>
                            <small><?= date('M d, Y h:i A', strtotime($announcement['created_at'])); ?></small>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Add Announcement Modal -->
<div class="modal fade" id="addAnnouncementModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Announcement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea class="form-control" name="content" rows="6" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_announcement" class="btn btn-primary">Publish Announcement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Announcement Modal -->
<div class="modal fade" id="editAnnouncementModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Announcement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="announcement_id" id="edit_id">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" id="edit_title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea class="form-control" name="content" id="edit_content" rows="6" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="edit_announcement" class="btn btn-primary">Update Announcement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.edit-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        document.getElementById('edit_id').value = btn.dataset.id;
        document.getElementById('edit_title').value = btn.dataset.title;
        document.getElementById('edit_content').value = btn.dataset.content;
    });
});
</script>

<?php include '../includes/footer.php'; ?>
