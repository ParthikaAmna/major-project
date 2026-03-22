<?php
header('Content-Type: application/json');
session_start();

// Check if user is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    echo json_encode(['error' => 'Access denied']);
    exit();
}

// Database connection - use same as db_connect.php
$conn = mysqli_connect("localhost", "root", "", "cyberguard");
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch($action) {
    case 'get_stats':
        // Get dashboard statistics
        $users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
        $questions_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM quiz_questions"))['count'];
        $active_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT user_id) as count FROM quiz_results WHERE DATE(submitted_at) = CURDATE()"))['count'];
        $avg_score = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(percentage) as avg FROM quiz_results"))['avg'];
        
        echo json_encode([
            'totalUsers' => $users_count,
            'totalQuizzes' => $questions_count,
            'activeUsers' => $active_users,
            'avgScore' => $avg_score ? round($avg_score, 2) . '%' : '0%'
        ]);
        break;
        
    case 'get_users':
        $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
        $users = [];
        while($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
        echo json_encode($users);
        break;
        
    case 'get_questions':
        $result = mysqli_query($conn, "SELECT * FROM quiz_questions ORDER BY id DESC");
        $questions = [];
        while($row = mysqli_fetch_assoc($result)) {
            $questions[] = $row;
        }
        echo json_encode($questions);
        break;
        
    case 'get_content':
        if (isset($_GET['id'])) {
            // Get single content by ID
            $id = intval($_GET['id']);
            $result = mysqli_query($conn, "SELECT * FROM content WHERE id = $id");
            if ($row = mysqli_fetch_assoc($result)) {
                echo json_encode(['success' => true, 'content' => $row]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Content not found']);
            }
        } else {
            // Get all content
            $result = mysqli_query($conn, "SELECT * FROM content ORDER BY created_at DESC");
            $content = [];
            while($row = mysqli_fetch_assoc($result)) {
                $content[] = $row;
            }
            echo json_encode($content);
        }
        break;
        
    case 'save_question':
        $question = mysqli_real_escape_string($conn, $_POST['question']);
        $option_a = mysqli_real_escape_string($conn, $_POST['option_a']);
        $option_b = mysqli_real_escape_string($conn, $_POST['option_b']);
        $option_c = mysqli_real_escape_string($conn, $_POST['option_c']);
        $option_d = mysqli_real_escape_string($conn, $_POST['option_d']);
        $correct_answer = mysqli_real_escape_string($conn, $_POST['correct_answer']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        
        $sql = "INSERT INTO quiz_questions (question, option_a, option_b, option_c, option_d, correct_answer, category) 
                VALUES ('$question', '$option_a', '$option_b', '$option_c', '$option_d', '$correct_answer', '$category')";
        
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['success' => true, 'message' => 'Question added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
        }
        break;
        
    case 'save_content':
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $content_type = mysqli_real_escape_string($conn, $_POST['content_type']);
        $status = mysqli_real_escape_string($conn, $_POST['status']);
        $content = mysqli_real_escape_string($conn, $_POST['content']);
        $created_by = $_SESSION['user_id'];
        
        $sql = "INSERT INTO content (title, content_type, status, content, created_by) 
                VALUES ('$title', '$content_type', '$status', '$content', '$created_by')";
        
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['success' => true, 'message' => 'Content saved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
        }
        break;
        
    case 'get_recent_activity':
        // Sample recent activity (you can make this real later)
        $activities = [
            ['description' => 'New user registered', 'time' => '2 hours ago'],
            ['description' => 'Quiz completed by test@example.com', 'time' => '4 hours ago'],
            ['description' => 'New quiz question added', 'time' => '1 day ago'],
            ['description' => 'System backup completed', 'time' => '2 days ago']
        ];
        echo json_encode($activities);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
}
?>