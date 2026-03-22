<?php
session_start();
include 'db_connect.php';

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("<script>alert('Unauthorized access!'); window.location.href='login.html';</script>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $short_description = mysqli_real_escape_string($conn, $_POST['short_description']);
    $content_type = mysqli_real_escape_string($conn, $_POST['type']);
    $badge_type = mysqli_real_escape_string($conn, $_POST['badge_type']);
    $icon_class = mysqli_real_escape_string($conn, $_POST['icon_class']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    
    // Generate slug from title (URL-friendly)
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    $slug = mysqli_real_escape_string($conn, $slug);
    
    // Check if slug already exists for other content
    $check_slug = mysqli_query($conn, "SELECT id FROM content WHERE slug = '$slug' AND id != $id");
    if (mysqli_num_rows($check_slug) > 0) {
        $counter = 1;
        $original_slug = $slug;
        while (mysqli_num_rows($check_slug) > 0) {
            $slug = $original_slug . '-' . $counter;
            $check_slug = mysqli_query($conn, "SELECT id FROM content WHERE slug = '$slug' AND id != $id");
            $counter++;
        }
    }
    
    $sql = "UPDATE content SET 
            title = '$title', 
            slug = '$slug',
            short_description = '$short_description', 
            content_type = '$content_type', 
            badge_type = '$badge_type', 
            icon_class = '$icon_class', 
            content = '$content' 
            WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Content updated successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
} else {
    header("Location: admin_dashboard.php");
}
?>
