<?php
session_start();
include 'db_connect.php';

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die(json_encode(['error' => 'Unauthorized']));
}

// Get total users (exclude admins)
$users_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE is_admin = 0");
$total_users = mysqli_fetch_assoc($users_result)['total'];

// Get total quiz questions
$quiz_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM quiz_questions");
$total_quizzes = mysqli_fetch_assoc($quiz_result)['total'];

// Get total content
$content_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM content");
$total_content = mysqli_fetch_assoc($content_result)['total'];

// Get active users today (logged in today, exclude admins)
$today = date('Y-m-d');
$active_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE DATE(last_login) = '$today' AND is_admin = 0");
$active_today = mysqli_fetch_assoc($active_result)['total'];

// Get average quiz score (if quiz_results table exists)
$avg_score = 0;
$score_check = mysqli_query($conn, "SHOW TABLES LIKE 'quiz_results'");
if (mysqli_num_rows($score_check) > 0) {
    $score_result = mysqli_query($conn, "SELECT AVG(score) as avg_score FROM quiz_results");
    if ($score_result && mysqli_num_rows($score_result) > 0) {
        $avg_score = mysqli_fetch_assoc($score_result)['avg_score'];
        $avg_score = round($avg_score, 0);
    }
}

// Return JSON
echo json_encode([
    'total_users' => $total_users,
    'total_quizzes' => $total_quizzes,
    'total_content' => $total_content,
    'active_today' => $active_today,
    'avg_score' => $avg_score
]);
?>
