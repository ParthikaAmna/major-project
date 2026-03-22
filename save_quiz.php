<?php
session_start();
include 'db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Please login first!");
}

$user_id = $_SESSION['user_id'];
$score = $_POST['score'];
$total_questions = $_POST['total_questions'];
$percentage = $_POST['percentage'];

// Fetch user details for email
$user_query = "SELECT * FROM users WHERE id = '$user_id'";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);
$user_name = !empty($user['name']) ? $user['name'] : $user['username'];
$user_email = $user['email'];

// Save to database (created_at will be set automatically)
$sql = "INSERT INTO quiz_results (user_id, score, total_questions, percentage) 
        VALUES ('$user_id', '$score', '$total_questions', '$percentage')";

if (mysqli_query($conn, $sql)) {
    
    // Send email to user with quiz results
    $to = $user_email;
    $subject = "CyberGuard Quiz Results - Your Performance Report";
    
    // Create email message
    $message = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; background: #f4f4f4; }
            .header { background: linear-gradient(135deg, #00d4ff, #7b2cbf); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: white; padding: 30px; border-radius: 0 0 10px 10px; }
            .result-box { background: #e8f4f8; border-left: 4px solid #00d4ff; padding: 15px; margin: 20px 0; }
            .score { font-size: 24px; font-weight: bold; color: #00d4ff; }
            .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🛡️ CyberGuard Quiz Results</h1>
            </div>
            <div class='content'>
                <h2>Hello, " . htmlspecialchars($user_name) . "!</h2>
                <p>Thank you for attempting the CyberGuard Cybersecurity Quiz.</p>
                
                <div class='result-box'>
                    <h3>Your Performance Summary:</h3>
                    <p><strong>Score:</strong> <span class='score'>" . $score . " / " . $total_questions . "</span></p>
                    <p><strong>Percentage:</strong> " . number_format($percentage, 2) . "%</p>
                    <p><strong>Submitted At:</strong> " . date('F j, Y, g:i a') . "</p>
                </div>
                
                <p><strong>Performance Rating:</strong></p>";
    
    if ($percentage >= 80) {
        $message .= "<p style='color: #28a745; font-weight: bold;'>✅ Excellent! You have a strong understanding of cybersecurity concepts.</p>";
    } elseif ($percentage >= 60) {
        $message .= "<p style='color: #ffc107; font-weight: bold;'>⚠️ Good effort! Consider reviewing some topics to strengthen your knowledge.</p>";
    } else {
        $message .= "<p style='color: #dc3545; font-weight: bold;'>📚 Keep learning! We recommend revisiting the course materials for better understanding.</p>";
    }
    
    $message .= "
                <p>Keep enhancing your cybersecurity knowledge and stay protected!</p>
                
                <div class='footer'>
                    <p>This is an automated message from CyberGuard Platform.</p>
                    <p>© 2024 CyberGuard. All rights reserved.</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: CyberGuard <noreply@cyberguard.com>" . "\r\n";
    $headers .= "Reply-To: support@cyberguard.com" . "\r\n";
    
    // Send email
    if (mail($to, $subject, $message, $headers)) {
        echo "Quiz results saved successfully! An email with your results has been sent to " . $user_email;
    } else {
        echo "Quiz results saved successfully! However, we couldn't send the email. Please check your mail server configuration.";
    }
    
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
