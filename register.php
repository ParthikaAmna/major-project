<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name'] ?? '');
    
    // Check if user exists
    $check_sql = "SELECT id FROM users WHERE email = '$email' OR username = '$username'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('User already exists!'); window.location.href='register.html';</script>";
        exit();
    }
    
    // Insert new user
    $sql = "INSERT INTO users (username, email, password, full_name) 
            VALUES ('$username', '$email', '$password', '$full_name')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful!'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.location.href='register.html';</script>";
    }
}
?>