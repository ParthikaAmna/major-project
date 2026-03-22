<?php
session_start();
include 'db_connect.php';

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("<script>alert('Unauthorized access!'); window.location.href='login.html';</script>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $short_description = mysqli_real_escape_string($conn, $_POST['short_description']);
    $content_type = mysqli_real_escape_string($conn, $_POST['type']);
    $badge_type = mysqli_real_escape_string($conn, $_POST['badge_type']);
    $icon_class = mysqli_real_escape_string($conn, $_POST['icon_class']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $created_by = $_SESSION['user_id'];
    
    // Generate slug from title (URL-friendly)
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
    
    // Escape the slug for database
    $slug = mysqli_real_escape_string($conn, $slug);
    
    // Check if slug already exists, if so, append a number
    $check_slug = mysqli_query($conn, "SELECT id FROM content WHERE slug = '$slug'");
    if (mysqli_num_rows($check_slug) > 0) {
        $counter = 1;
        $original_slug = $slug;
        while (mysqli_num_rows($check_slug) > 0) {
            $slug = $original_slug . '-' . $counter;
            $check_slug = mysqli_query($conn, "SELECT id FROM content WHERE slug = '$slug'");
            $counter++;
        }
    }
    
    // Debug: Verify slug is not empty
    if (empty($slug)) {
        echo "<script>alert('Error: Could not generate slug from title'); window.history.back();</script>";
        exit();
    }
    
    $sql = "INSERT INTO content (title, slug, short_description, content_type, badge_type, icon_class, content, status, created_by, created_at) 
            VALUES ('$title', '$slug', '$short_description', '$content_type', '$badge_type', '$icon_class', '$content', 'Published', '$created_by', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Content added successfully! It will now appear on the home page.'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
}
?>
