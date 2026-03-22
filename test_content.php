<?php
// Test script to verify content is in database
session_start();
include 'db_connect.php';

echo "<h2>Content Database Test</h2>";
echo "<hr>";

// Check database connection
if (!$conn) {
    echo "<p style='color: red;'>❌ Database connection failed: " . mysqli_connect_error() . "</p>";
    exit;
}
echo "<p style='color: green;'>✓ Database connected successfully</p>";

// Check if content table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'content'");
if (mysqli_num_rows($table_check) == 0) {
    echo "<p style='color: red;'>❌ Table 'content' does not exist!</p>";
    echo "<p>You need to create the content table. Here's the SQL:</p>";
    echo "<pre>
CREATE TABLE content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    short_description TEXT,
    content_type VARCHAR(50),
    badge_type VARCHAR(50),
    icon_class VARCHAR(100),
    content LONGTEXT,
    status VARCHAR(20) DEFAULT 'Draft',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
</pre>";
    exit;
}
echo "<p style='color: green;'>✓ Table 'content' exists</p>";

// Count total content
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM content");
$count_row = mysqli_fetch_assoc($count_query);
$total_content = $count_row['total'];

echo "<p><strong>Total content in database:</strong> {$total_content}</p>";

// Count published content
$published_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM content WHERE status = 'Published'");
$published_row = mysqli_fetch_assoc($published_query);
$total_published = $published_row['total'];

echo "<p><strong>Published content:</strong> {$total_published}</p>";

if ($total_published == 0) {
    echo "<p style='color: orange;'>⚠ No published content found! Make sure content status is 'Published'</p>";
} else {
    echo "<p style='color: green;'>✓ Published content found!</p>";
}

// List all content
$content_query = mysqli_query($conn, "SELECT id, title, slug, status, created_at FROM content ORDER BY created_at DESC");

echo "<hr>";
echo "<h3>All Content:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>ID</th><th>Title</th><th>Slug</th><th>Status</th><th>Created</th><th>Link</th></tr>";

if (mysqli_num_rows($content_query) > 0) {
    while ($content = mysqli_fetch_assoc($content_query)) {
        $status_color = $content['status'] == 'Published' ? 'green' : 'orange';
        echo "<tr>";
        echo "<td>{$content['id']}</td>";
        echo "<td>{$content['title']}</td>";
        echo "<td>{$content['slug']}</td>";
        echo "<td style='color: {$status_color};'><strong>{$content['status']}</strong></td>";
        echo "<td>{$content['created_at']}</td>";
        echo "<td><a href='content.php?slug={$content['slug']}' target='_blank'>View</a></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6' style='text-align: center;'>No content found</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "<h3>Test Query (Same as index.php uses):</h3>";
$test_query = "SELECT * FROM content WHERE status = 'Published' ORDER BY created_at DESC LIMIT 12";
echo "<pre>$test_query</pre>";

$test_result = mysqli_query($conn, $test_query);
if (!$test_result) {
    echo "<p style='color: red;'>❌ Query failed: " . mysqli_error($conn) . "</p>";
} else {
    $num_results = mysqli_num_rows($test_result);
    echo "<p style='color: green;'>✓ Query successful! Found {$num_results} results</p>";
    
    if ($num_results > 0) {
        echo "<h4>Results:</h4>";
        while ($item = mysqli_fetch_assoc($test_result)) {
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
            echo "<strong>{$item['title']}</strong><br>";
            echo "Slug: {$item['slug']}<br>";
            echo "Type: {$item['content_type']}<br>";
            echo "Badge: {$item['badge_type']}<br>";
            echo "Icon: {$item['icon_class']}<br>";
            echo "Status: {$item['status']}<br>";
            echo "</div>";
        }
    }
}

mysqli_close($conn);
?>
