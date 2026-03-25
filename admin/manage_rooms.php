<?php 
require_once '../includes/session.php';
require_once '../includes/db.php'; // $conn

redirectIfNotLoggedIn();
if (!isAdmin()) {
    header("Location: ../login.php");
    exit();
}

// Handle Add Room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_room'])) {
    $room_number = isset($_POST['room_number']) ? $conn->real_escape_string($_POST['room_number']) : '';
    $type = isset($_POST['type']) ? $conn->real_escape_string($_POST['type']) : 'single';
    $capacity = isset($_POST['capacity']) ? (int)$_POST['capacity'] : 1;
    $status = isset($_POST['status']) ? $conn->real_escape_string($_POST['status']) : 'available';
    $floor = isset($_POST['floor']) ? $conn->real_escape_string($_POST['floor']) : '';

    $image_name = null;

    // Simple image upload without resizing (avoid GD errors)
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $tmp = $_FILES['image']['tmp_name'];
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $target = '../uploads/rooms/' . $filename;
        if(move_uploaded_file($tmp, $target)){
            $image_name = $filename;
        }
    }

    $conn->query("INSERT INTO rooms (room_number, type, capacity, current_occupancy, status, floor, image, created_at) 
                  VALUES ('$room_number', '$type', $capacity, 0, '$status', '$floor', ".($image_name ? "'$image_name'" : "NULL").", NOW())");

    $_SESSION['message'] = "New room added successfully!";
    header("Location: manage_rooms.php");
    exit();
}

// Handle Delete Room
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] == 'delete') {
    $room_id = (int)$_GET['id'];

    $img_res = $conn->query("SELECT image FROM rooms WHERE id=$room_id")->fetch_assoc();
    if(!empty($img_res['image']) && file_exists('../uploads/rooms/'.$img_res['image'])){
        unlink('../uploads/rooms/'.$img_res['image']);
    }

    $conn->query("DELETE FROM rooms WHERE id=$room_id");
    $_SESSION['message'] = "Room deleted successfully!";
    header("Location: manage_rooms.php");
    exit();
}

// Get all rooms
$rooms = [];
$result = $conn->query("SELECT * FROM rooms ORDER BY room_number");
while ($row = $result->fetch_assoc()) {
    $rooms[] = $row;
}
?>

<?php include '../includes/header.php'; ?>
<?php include 'navbar.php'; ?>

<body style="background: url('../uploads/images/hos10.jpg') no-repeat center center fixed; background-size: cover; padding-top:1px;">
<div class="container" style="background: rgba(255,255,255,0.65); border-radius: 10px; padding: 20px; margin-top:56px;">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Manage Rooms</h2>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            <i class="fas fa-plus"></i> Add New Room
        </button>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="table-light">
                    <tr>
                        <th>Room Number</th>
                        <th>Floor</th>
                        <!-- <th>Type</th> -->
                        <th>Capacity</th>
                        <th>Current Occupancy</th>
                        <th>Status</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?= htmlspecialchars($room['room_number']); ?></td>
                        <td><?= htmlspecialchars($room['floor']); ?></td>
                        <!-- <td><?= ucfirst(htmlspecialchars($room['type'])); ?></td> -->
                        <td><?= $room['capacity']; ?></td>
                        <td><?= $room['current_occupancy']; ?></td>
                        <td><?= ucfirst(htmlspecialchars($room['status'])); ?></td>
                        <td>
                            <?php if(!empty($room['image']) && file_exists('../uploads/rooms/'.$room['image'])): ?>
                                <img src="../uploads/rooms/<?= $room['image']; ?>" width="50" height="50" class="rounded">
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="manage_rooms.php?action=delete&id=<?= $room['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1" aria-labelledby="addRoomLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addRoomLabel">Add New Room</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Room Number</label>
                <input type="text" name="room_number" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Floor</label>
                <input type="text" name="floor" class="form-control" required>
            </div>
            <!-- <div class="mb-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-select" required>
                    <option value="single">Single</option>
                    <option value="double">Double</option>
                    <option value="triple">Triple</option>
                </select>
            </div> -->
            <div class="mb-3">
                <label class="form-label">Capacity</label>
                <input type="number" name="capacity" class="form-control" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="available">Available</option>
                    <option value="occupied">Occupied</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Room Image</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" name="add_room" class="btn btn-success">Add Room</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php include '../includes/footer.php'; ?>
