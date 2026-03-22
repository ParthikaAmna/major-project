<?php
session_start();
include 'db_connect.php';

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("Unauthorized");
}

$type = isset($_GET['type']) ? $_GET['type'] : '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    if ($type == 'content') {
        $sql = "DELETE FROM content WHERE id = $id";
    } elseif ($type == 'quiz') {
        $sql = "DELETE FROM quiz_questions WHERE id = $id";
    } elseif ($type == 'user') {
        // Don't allow deleting yourself
        if ($id == $_SESSION['user_id']) {
            die("<script>alert('Cannot delete your own account!'); window.history.back();</script>");
        }
        $sql = "DELETE FROM users WHERE id = $id";
    }
    
    if (isset($sql) && mysqli_query($conn, $sql)) {
        echo "<script>alert('Deleted successfully!'); window.history.back();</script>";
    } else {
        echo "<script>alert('Error deleting record!'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Invalid ID!'); window.history.back();</script>";
}
?>
