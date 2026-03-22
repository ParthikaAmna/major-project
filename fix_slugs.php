<?php
session_start();
include 'db_connect.php';

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("<script>alert('Unauthorized access!'); window.location.href='login.html';</script>");
}

echo "<h2>Slug Fix Script</h2>";
echo "<hr>";

// Find all content with empty or missing slugs
$query = "SELECT id, title, slug FROM content WHERE slug IS NULL OR slug = ''";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
    exit;
}

$fixed_count = 0;

if (mysqli_num_rows($result) > 0) {
    echo "<h3>Found " . mysqli_num_rows($result) . " content items with missing slugs:</h3>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
        echo "<strong>ID:</strong> {$row['id']}<br>";
        echo "<strong>Title:</strong> {$row['title']}<br>";
        echo "<strong>Current Slug:</strong> " . ($row['slug'] ? $row['slug'] : '<em>empty</em>') . "<br>";
        
        // Generate slug from title
        $new_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $row['title']), '-'));
        
        // Check if slug already exists, if so, append a number
        $check_slug = mysqli_query($conn, "SELECT id FROM content WHERE slug = '$new_slug' AND id != {$row['id']}");
        if (mysqli_num_rows($check_slug) > 0) {
            $counter = 1;
            $original_slug = $new_slug;
            while (mysqli_num_rows($check_slug) > 0) {
                $new_slug = $original_slug . '-' . $counter;
                $check_slug = mysqli_query($conn, "SELECT id FROM content WHERE slug = '$new_slug' AND id != {$row['id']}");
                $counter++;
            }
        }
        
        echo "<strong>New Slug:</strong> <span style='color: green;'>{$new_slug}</span><br>";
        
        // Update the slug
        $update_query = "UPDATE content SET slug = '" . mysqli_real_escape_string($conn, $new_slug) . "' WHERE id = {$row['id']}";
        if (mysqli_query($conn, $update_query)) {
            echo "<span style='color: green;'>✓ Fixed successfully!</span><br>";
            $fixed_count++;
        } else {
            echo "<span style='color: red;'>✗ Error: " . mysqli_error($conn) . "</span><br>";
        }
        
        echo "</div>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>Fixed {$fixed_count} content items!</h3>";
    echo "<p><a href='admin_dashboard.php' style='padding: 10px 20px; background: #00d4ff; color: #000; text-decoration: none; border-radius: 5px;'>Back to Admin Dashboard</a></p>";
    echo "<p><a href='index.php' style='padding: 10px 20px; background: #00d4ff; color: #000; text-decoration: none; border-radius: 5px;'>View Home Page</a></p>";
} else {
    echo "<p style='color: green;'>✓ All content items have valid slugs!</p>";
    echo "<p><a href='admin_dashboard.php'>Back to Admin Dashboard</a></p>";
}

mysqli_close($conn);
?>
