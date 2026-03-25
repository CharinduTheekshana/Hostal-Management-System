<?php
// Database configuration
$host = "localhost";
$user = "root";       // your MySQL username
$password = "";       // your MySQL password
$database = "final_project"; // your database name

function importSchema(mysqli $conn): void {
    $schemaFile = __DIR__ . '/../database.sql';

    if (!is_readable($schemaFile)) {
        die("Database setup file not found: " . $schemaFile);
    }

    $schemaSql = file_get_contents($schemaFile);
    if ($schemaSql === false) {
        die("Unable to read database setup file.");
    }

    if (!$conn->multi_query($schemaSql)) {
        die("Database setup failed: " . $conn->error);
    }

    // Clear all result sets from multi_query
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());

    if ($conn->error) {
        die("Database setup failed: " . $conn->error);
    }
}

function ensureCoreTables(mysqli $conn): void {
    $requiredTables = [
        'users',
        'rooms',
        'room_allocations',
        'complaints',
        'fees',
        'student_leaves',
        'emergency_alerts',
        'announcements',
        'announcement_reads'
    ];

    foreach ($requiredTables as $table) {
        $exists = $conn->query("SHOW TABLES LIKE '{$table}'");
        if (!$exists || $exists->num_rows === 0) {
            importSchema($conn);
            return;
        }

        try {
            $healthCheck = $conn->query("SELECT 1 FROM `{$table}` LIMIT 1");
            if ($healthCheck instanceof mysqli_result) {
                $healthCheck->free();
            }
        } catch (mysqli_sql_exception $e) {
            $msg = strtolower($e->getMessage());
            if (strpos($msg, "doesn't exist in engine") !== false || strpos($msg, "does not exist in engine") !== false) {
                $conn->query("SET FOREIGN_KEY_CHECKS=0");
                $conn->query("DROP TABLE IF EXISTS `{$table}`");
                $conn->query("SET FOREIGN_KEY_CHECKS=1");
                importSchema($conn);
                return;
            }
            die("Database error: " . $e->getMessage());
        }
    }
}

function ensureDefaultUsers(mysqli $conn): void {
    $defaults = [
        [
            'full_name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@hostel.com',
            'password' => 'admin123',
            'phone' => '0000000000',
            'role' => 'admin'
        ],
        [
            'full_name' => 'Warden User',
            'username' => 'warden',
            'email' => 'warden@hostel.com',
            'password' => 'warden123',
            'phone' => '1111111111',
            'role' => 'warden'
        ]
    ];

    $select = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $insert = $conn->prepare("INSERT INTO users (full_name, username, email, password, phone, role, status) VALUES (?, ?, ?, ?, ?, ?, 'active')");
    $update = $conn->prepare("UPDATE users SET full_name=?, username=?, password=?, phone=?, role=?, status='active' WHERE email=?");

    if (!$select || !$insert || !$update) {
        die("Failed to prepare default user queries: " . $conn->error);
    }

    foreach ($defaults as $user) {
        $email = $user['email'];
        $select->bind_param("s", $email);
        $select->execute();
        $existing = $select->get_result()->fetch_assoc();

        $hashed = password_hash($user['password'], PASSWORD_DEFAULT);
        if ($existing) {
            $update->bind_param(
                "ssssss",
                $user['full_name'],
                $user['username'],
                $hashed,
                $user['phone'],
                $user['role'],
                $email
            );
            $update->execute();
        } else {
            $insert->bind_param(
                "ssssss",
                $user['full_name'],
                $user['username'],
                $email,
                $hashed,
                $user['phone'],
                $user['role']
            );
            $insert->execute();
        }
    }

    $select->close();
    $insert->close();
    $update->close();
}

// Create server connection first, then ensure database exists
$conn = new mysqli($host, $user, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Ensure the target database exists and select it
if (!$conn->query("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die("Database creation failed: " . $conn->error);
}

if (!$conn->select_db($database)) {
    die("Database selection failed: " . $conn->error);
}

// Ensure all core tables exist and are readable.
ensureCoreTables($conn);
ensureDefaultUsers($conn);
?>
