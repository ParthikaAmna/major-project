<?php
session_start();
include 'db_connect.php';

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("<script>alert('Unauthorized access!'); window.location.href='login.html';</script>");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = mysqli_real_escape_string($conn, $_POST['question']);
    $option_a = mysqli_real_escape_string($conn, $_POST['option_a']);
    $option_b = mysqli_real_escape_string($conn, $_POST['option_b']);
    $option_c = mysqli_real_escape_string($conn, $_POST['option_c']);
    $option_d = mysqli_real_escape_string($conn, $_POST['option_d']);
    $correct_answer = mysqli_real_escape_string($conn, $_POST['correct_answer']);
    
    $sql = "INSERT INTO quiz_questions (question, option_a, option_b, option_c, option_d, correct_answer, created_at) 
            VALUES ('$question', '$option_a', '$option_b', '$option_c', '$option_d', '$correct_answer', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Quiz question added successfully!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.history.back();</script>";
    }
}
?>
