<?php
// Database setup script
$host = "localhost";
$user = "root";
$password = "";
$database = "final_project";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read SQL file
$sql_file = __DIR__ . '/database.sql';
$sql_queries = file_get_contents($sql_file);

// Split by semicolon and execute each query
$queries = array_filter(array_map('trim', explode(';', $sql_queries)));

$created_tables = 0;
$errors = [];

foreach ($queries as $query) {
    if (!empty($query)) {
        if ($conn->query($query) === TRUE) {
            $created_tables++;
        } else {
            $errors[] = $conn->error;
        }
    }
}

$conn->close();

// Display results
?>
<!DOCTYPE html>
<html>
<head>
    <title>Database Setup</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .success { color: green; padding: 10px; background: #e8f5e9; border-radius: 5px; }
        .error { color: red; padding: 10px; background: #ffebee; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Database Setup Status</h1>
    
    <?php if (count($errors) === 0): ?>
        <div class="success">
            <strong>✓ Success!</strong><br>
            Database tables created successfully!<br>
            Executed <?php echo $created_tables; ?> queries.
            <br><br>
            <a href="login.php">Go to Login Page</a>
        </div>
    <?php else: ?>
        <div class="error">
            <strong>✗ Errors encountered:</strong><br>
            <?php foreach ($errors as $error): ?>
                - <?php echo $error; ?><br>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
