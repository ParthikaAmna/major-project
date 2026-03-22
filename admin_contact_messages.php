<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db_connect.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $message_id = intval($_POST['message_id']);
    $new_status = $_POST['status'];
    
    $update_sql = "UPDATE contact_messages SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("si", $new_status, $message_id);
    $stmt->execute();
    $stmt->close();
}

// Handle delete
if (isset($_GET['delete'])) {
    $message_id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM contact_messages WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $message_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_contact_messages.php");
    exit();
}

// Get filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Fetch messages
if ($status_filter == 'all') {
    $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    if (!$result) {
        die("Error fetching messages: " . mysqli_error($conn));
    }
} else {
    $sql = "SELECT * FROM contact_messages WHERE status = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error preparing statement: " . mysqli_error($conn));
    }
    $stmt->bind_param("s", $status_filter);
    $stmt->execute();
    $result = $stmt->get_result();
}

// Get counts with error handling
$unread_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'");
$unread_count = $unread_result ? mysqli_fetch_assoc($unread_result)['count'] : 0;

$read_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'read'");
$read_count = $read_result ? mysqli_fetch_assoc($read_result)['count'] : 0;

$total_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM contact_messages");
$total_count = $total_result ? mysqli_fetch_assoc($total_result)['count'] : 0;
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - CyberGuard Admin</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container {
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .admin-header {
            max-width: 1400px;
            margin: 0 auto 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .admin-header h1 {
            color: var(--neon-cyan);
            font-size: 2rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .back-btn {
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            background: var(--cyber-blue);
            transform: translateY(-2px);
        }
        
        .stats-grid {
            max-width: 1400px;
            margin: 0 auto 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .stat-card {
            background: rgba(15, 20, 35, 0.95);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.3);
        }
        
        .stat-card .icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stat-card.unread .icon { color: #ef4444; }
        .stat-card.read .icon { color: #3b82f6; }
        .stat-card.replied .icon { color: #10b981; }
        .stat-card.total .icon { color: var(--neon-cyan); }
        
        .stat-card .number {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-card .label {
            color: #a0aec0;
            font-size: 1rem;
        }
        
        .filter-tabs {
            max-width: 1400px;
            margin: 0 auto 30px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-tab {
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #a0aec0;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .filter-tab.active,
        .filter-tab:hover {
            background: var(--cyber-blue);
            color: white;
            border-color: var(--cyber-blue);
        }
        
        .messages-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .message-card {
            background: rgba(15, 20, 35, 0.95);
            border: 1px solid rgba(0, 212, 255, 0.3);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .message-card:hover {
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.2);
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            gap: 20px;
        }
        
        .message-info h3 {
            color: white;
            font-size: 1.3rem;
            margin-bottom: 8px;
        }
        
        .message-meta {
            display: flex;
            gap: 20px;
            color: #a0aec0;
            font-size: 0.9rem;
            flex-wrap: wrap;
        }
        
        .message-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-badge.unread {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid #ef4444;
        }
        
        .status-badge.read {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid #3b82f6;
        }
        
        .status-badge.replied {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid #10b981;
        }
        
        .message-content {
            background: rgba(255, 255, 255, 0.03);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .message-content p {
            color: #e5e7eb;
            line-height: 1.6;
            margin: 0;
        }
        
        .message-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .action-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .action-btn.primary {
            background: var(--cyber-blue);
            color: white;
        }
        
        .action-btn.success {
            background: #10b981;
            color: white;
        }
        
        .action-btn.danger {
            background: #ef4444;
            color: white;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 212, 255, 0.3);
        }
        
        .no-messages {
            text-align: center;
            padding: 60px 20px;
            color: #a0aec0;
        }
        
        .no-messages i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .message-header {
                flex-direction: column;
            }
            
            .admin-header {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="matrix-bg"></div>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1><i class="fas fa-envelope-open-text"></i> Contact Messages</h1>
            <a href="admin_dashboard.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
        
        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card unread">
                <div class="icon"><i class="fas fa-envelope"></i></div>
                <div class="number"><?php echo $unread_count; ?></div>
                <div class="label">Unread</div>
            </div>
            <div class="stat-card read">
                <div class="icon"><i class="fas fa-envelope-open"></i></div>
                <div class="number"><?php echo $read_count; ?></div>
                <div class="label">Read</div>
            </div>
            <div class="stat-card total">
                <div class="icon"><i class="fas fa-inbox"></i></div>
                <div class="number"><?php echo $total_count; ?></div>
                <div class="label">Total Messages</div>
            </div>
        </div>
        
        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="?status=all" class="filter-tab <?php echo $status_filter == 'all' ? 'active' : ''; ?>">
                All Messages
            </a>
            <a href="?status=unread" class="filter-tab <?php echo $status_filter == 'unread' ? 'active' : ''; ?>">
                Unread
            </a>
            <a href="?status=read" class="filter-tab <?php echo $status_filter == 'read' ? 'active' : ''; ?>">
                Read
            </a>
        </div>
        
        <!-- Messages -->
        <div class="messages-container">
            <?php 
            // Debug: Show row count
            $row_count = mysqli_num_rows($result);
            if ($row_count > 0): 
            ?>
                <?php while ($message = mysqli_fetch_assoc($result)): ?>
                    <div class="message-card">
                        <div class="message-header">
                            <div class="message-info">
                                <h3><?php echo htmlspecialchars($message['subject']); ?></h3>
                                <div class="message-meta">
                                    <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($message['name']); ?></span>
                                    <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($message['email']); ?></span>
                                    <span><i class="fas fa-clock"></i> <?php echo date('M d, Y - h:i A', strtotime($message['created_at'])); ?></span>
                                </div>
                            </div>
                            <span class="status-badge <?php echo $message['status']; ?>">
                                <?php echo ucfirst($message['status']); ?>
                            </span>
                        </div>
                        
                        <div class="message-content">
                            <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                        </div>
                        
                        <div class="message-actions">
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                <?php if ($message['status'] == 'unread'): ?>
                                    <input type="hidden" name="status" value="read">
                                    <button type="submit" name="update_status" class="action-btn primary">
                                        <i class="fas fa-eye"></i> Mark as Read
                                    </button>
                                <?php endif; ?>
                            </form>
                            <a href="?delete=<?php echo $message['id']; ?>" class="action-btn danger" onclick="return confirm('Are you sure you want to delete this message?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-messages">
                    <i class="fas fa-inbox"></i>
                    <h2>No messages found</h2>
                    <p>There are no contact messages in this category.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>
<?php
mysqli_close($conn);
?>
