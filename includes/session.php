<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isWarden() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'warden';
}

function isStudent() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'student';
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: ../login.php");
        exit();
    }
}

function redirectBasedOnRole() {
    if (isLoggedIn()) {
        if (isAdmin()) {
            header("Location: admin/admin_dashboard.php");
        } elseif (isWarden()) {
            header("Location: warden/warden_dashboard.php");
        } elseif (isStudent()) {
            header("Location: student/student_dashboard.php");
        }
        exit();
    }
}
?>