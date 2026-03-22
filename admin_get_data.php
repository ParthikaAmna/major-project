<?php
session_start();
include 'db_connect.php';

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    die("<script>alert('Unauthorized access!'); window.location.href='login.html';</script>");
}

$type = isset($_GET['type']) ? $_GET['type'] : '';

if ($type == 'content') {
    // Get all content
    $sql = "SELECT c.*, u.username as author 
            FROM content c 
            LEFT JOIN users u ON c.created_by = u.id 
            ORDER BY c.created_at DESC";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $date = date('M d, Y', strtotime($row['created_at']));
            $short_desc = isset($row['short_description']) ? (strlen($row['short_description']) > 50 ? substr($row['short_description'], 0, 50) . '...' : $row['short_description']) : 'N/A';
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td><strong>{$row['title']}</strong></td>";
            echo "<td style='max-width: 250px; font-size: 0.9rem; color: #a0aec0;'>{$short_desc}</td>";
            echo "<td><span class='badge' style='background: #00d4ff20; color: #00d4ff; padding: 5px 10px; border-radius: 20px;'>{$row['content_type']}</span></td>";
            echo "<td>{$row['author']}</td>";
            echo "<td>{$date}</td>";
            echo "<td>";
            echo "<button class='action-btn' style='padding: 8px 15px; font-size: 0.9rem; margin-right: 5px; background: #4ECDC4;' onclick='editContent({$row['id']})'>";
            echo "<i class='fas fa-edit'></i></button>";
            echo "<button class='action-btn' style='padding: 8px 15px; font-size: 0.9rem; background: #ff6b6b;' onclick='deleteContent({$row['id']})'>";
            echo "<i class='fas fa-trash'></i></button>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7' style='text-align:center;'>No content found</td></tr>";
    }
    
} elseif ($type == 'quiz') {
    // Get all quiz questions
    $sql = "SELECT * FROM quiz_questions ORDER BY id ASC";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $question = strlen($row['question']) > 50 ? substr($row['question'], 0, 50) . '...' : $row['question'];
            
            // Get the full answer text based on correct_answer letter
            $correctAnswerText = '';
            switch(strtolower($row['correct_answer'])) {
                case 'a':
                    $correctAnswerText = $row['option_a'];
                    break;
                case 'b':
                    $correctAnswerText = $row['option_b'];
                    break;
                case 'c':
                    $correctAnswerText = $row['option_c'];
                    break;
                case 'd':
                    $correctAnswerText = $row['option_d'];
                    break;
            }
            
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$question}</td>";
            echo "<td><span class='badge' style='background: #4ECDC420; color: #4ECDC4; padding: 5px 10px; border-radius: 20px;'>" . strtoupper($row['correct_answer']) . ": {$correctAnswerText}</span></td>";
            echo "<td>";
            echo "<button class='action-btn' style='padding: 8px 15px; font-size: 0.9rem; background: #ff6b6b;' onclick='deleteQuiz({$row['id']})'>";
            echo "<i class='fas fa-trash'></i></button>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align:center;'>No quiz questions found</td></tr>";
    }
    
} elseif ($type == 'users') {
    // Get all users (exclude admins)
    $sql = "SELECT * FROM users WHERE is_admin = 0 ORDER BY id ASC";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $role = $row['is_admin'] == 1 ? 'Admin' : 'User';
            $lastLogin = $row['last_login'] ? date('M d, Y H:i', strtotime($row['last_login'])) : 'Never';
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td><strong>{$row['username']}</strong></td>";
            echo "<td>{$row['email']}</td>";
            echo "<td><span class='badge' style='background: " . ($row['is_admin'] ? '#00d4ff20' : '#7b2cbf20') . "; color: " . ($row['is_admin'] ? '#00d4ff' : '#7b2cbf') . "; padding: 5px 10px; border-radius: 20px;'>{$role}</span></td>";
            echo "<td>{$lastLogin}</td>";
            echo "<td>";
            echo "<button class='action-btn' style='padding: 8px 15px; font-size: 0.9rem; background: #ff6b6b;' onclick='deleteUser({$row['id']})'>";
            echo "<i class='fas fa-trash'></i></button>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='5' style='text-align:center;'>No users found</td></tr>";
    }
}
?>
