<?php
// Test database connection and tables
$host = "localhost";
$user = "root";
$password = "";
$database = "final_project";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h1>Database Status</h1>";
echo "<p>✓ Connected to MySQL successfully</p>";

// Get table count
$result = $conn->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = 'final_project'");
$table_count = $result->num_rows;

echo "<h2>Tables Found: " . $table_count . "</h2>";

if ($table_count > 0) {
    echo "<h3>Database is set up! ✓</h3>";
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . $row['TABLE_NAME'] . "</li>";
    }
    echo "</ul>";
    echo "<p><a href='login.php'>Go to Login Page →</a></p>";
} else {
    echo "<h3>Tables not found. Setting up database...</h3>";
    
    // Include and run the database setup
    include 'database.sql';
    
    echo "<p>Database setup completed!</p>";
    echo "<p><a href='test_db.php'>Refresh this page</a></p>";
}

$conn->close();
?>
