<?php
session_start();
// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.html");
    exit();
}
$adminName = $_SESSION['user_name'];

// Auto-fix: Check and repair any content with empty slugs
include 'db_connect.php';
$fix_query = "SELECT id, title, slug FROM content WHERE slug IS NULL OR slug = ''";
$fix_result = mysqli_query($conn, $fix_query);
if ($fix_result && mysqli_num_rows($fix_result) > 0) {
    while ($row = mysqli_fetch_assoc($fix_result)) {
        // Generate slug from title
        $new_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $row['title']), '-'));
        $new_slug = mysqli_real_escape_string($conn, $new_slug);
        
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
        
        // Update the slug
        mysqli_query($conn, "UPDATE content SET slug = '$new_slug' WHERE id = {$row['id']}");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CyberGuard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-container {
            min-height: 100vh;
            display: flex;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 250px;
            background: rgba(15, 20, 35, 0.95);
            border-right: 1px solid rgba(0, 212, 255, 0.3);
            padding: 30px 0;
        }
        
        .admin-logo {
            padding: 0 30px 30px;
            border-bottom: 1px solid rgba(0, 212, 255, 0.2);
            margin-bottom: 30px;
        }
        
        .admin-logo .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.8rem;
        }
        
        .admin-logo .logo i {
            color: var(--cyber-blue);
            font-size: 2rem;
        }
        
        .admin-nav {
            padding: 0 20px;
        }
        
        .admin-nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            color: #a0aec0;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        
        .admin-nav-item:hover,
        .admin-nav-item.active {
            background: rgba(0, 212, 255, 0.1);
            color: white;
            border-left: 4px solid var(--cyber-blue);
        }
        
        .admin-nav-item i {
            width: 20px;
            text-align: center;
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            padding: 30px;
            background: rgba(10, 15, 30, 0.8);
            overflow-y: auto;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .admin-welcome h1 {
            color: var(--cyber-blue);
            margin-bottom: 10px;
        }
        
        /* Admin Avatar */
        .admin-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(15, 20, 35, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00d4ff;
            font-weight: 700;
            font-size: 1.5rem;
            font-family: 'Orbitron', sans-serif;
            border: 2px solid var(--neon-cyan);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
        }
        
        .admin-profile {
            position: relative;
            display: inline-block;
        }
        
        .admin-avatar {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .admin-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(0, 212, 255, 0.8);
        }
        
        .admin-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 60px;
            background: rgba(15, 20, 35, 0.98);
            min-width: 220px;
            border: 1px solid var(--neon-cyan);
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow: hidden;
        }
        
        .admin-dropdown.show {
            display: block;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .admin-dropdown-header {
            padding: 15px;
            border-bottom: 1px solid rgba(0, 212, 255, 0.2);
            background: rgba(0, 212, 255, 0.05);
        }
        
        .admin-dropdown-header .admin-name {
            color: var(--neon-cyan);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 5px;
        }
        
        .admin-dropdown-header .admin-role {
            color: #a0aec0;
            font-size: 0.85rem;
        }
        
        .admin-dropdown a {
            color: #fff;
            padding: 12px 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
        }
        
        .admin-dropdown a:hover {
            background: rgba(0, 212, 255, 0.1);
            color: var(--neon-cyan);
            padding-left: 25px;
        }
        
        .admin-dropdown a i {
            font-size: 1rem;
        }
        
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: rgba(15, 20, 35, 0.8);
            padding: 25px;
            border-radius: 15px;
            border: 1px solid rgba(0, 212, 255, 0.2);
            text-align: center;
        }
        
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--cyber-blue);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
            margin: 10px 0;
        }
        
        .stat-label {
            color: #a0aec0;
            font-size: 0.9rem;
        }
        
        /* Content Areas */
        .content-area {
            background: rgba(15, 20, 35, 0.8);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border: 1px solid rgba(0, 212, 255, 0.2);
            display: none;
        }
        
        .content-area.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .area-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .action-btn {
            padding: 10px 25px;
            background: var(--cyber-blue);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }
        
        .action-btn:hover {
            background: #00b8e6;
            transform: translateY(-2px);
        }
        
        /* Tables */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .data-table th {
            background: rgba(0, 212, 255, 0.1);
            color: var(--cyber-blue);
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid var(--cyber-blue);
        }
        
        .data-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
        }
        
        .data-table tr:hover {
            background: rgba(0, 212, 255, 0.05);
        }
        
        /* Forms */
        .admin-form {
            max-width: 600px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 10px;
            color: #a0aec0;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: white;
            font-size: 1rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--cyber-blue);
            box-shadow: 0 0 15px rgba(0, 212, 255, 0.2);
        }
        
        /* Select dropdown styling */
        select.form-control {
            cursor: pointer;
            appearance: auto;
            -webkit-appearance: menulist;
            -moz-appearance: menulist;
        }
        
        select.form-control option {
            background: rgba(10, 14, 23, 0.98);
            color: white;
            padding: 10px;
        }
        
        select.form-control option:hover {
            background: rgba(0, 212, 255, 0.2);
        }
        
        select.form-control option:checked {
            background: linear-gradient(90deg, rgba(0, 212, 255, 0.3), rgba(123, 44, 191, 0.3));
            color: white;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: rgba(15, 20, 35, 0.95);
            padding: 40px;
            border-radius: 20px;
            border: 2px solid var(--cyber-blue);
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .close-modal {
            background: none;
            border: none;
            color: #ff6b6b;
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        /* Responsive */
        @media (max-width: 1024px) {
            .admin-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                padding: 20px;
            }
            
            .admin-nav {
                display: flex;
                overflow-x: auto;
                gap: 10px;
                padding: 0;
            }
            
            .admin-nav-item {
                white-space: nowrap;
                margin-bottom: 0;
            }
            
            .admin-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="admin-container">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <div class="logo">
                <i class="fas fa-user-shield"></i>
                <div>
                    <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                    <div style="font-size: 0.9rem; color: #00d4ff;">Admin Panel</div>
                </div>
            </div>
        </div>
        
        <nav class="admin-nav">
            <a href="#dashboard" class="admin-nav-item active" data-area="dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="#content" class="admin-nav-item" data-area="content">
                <i class="fas fa-file-alt"></i>
                <span>Content Management</span>
            </a>
            <a href="#quiz" class="admin-nav-item" data-area="quiz">
                <i class="fas fa-question-circle"></i>
                <span>Quiz Management</span>
            </a>
            <a href="#users" class="admin-nav-item" data-area="users">
                <i class="fas fa-users"></i>
                <span>User Management</span>
            </a>
            <a href="admin_contact_messages.php" class="admin-nav-item">
                <i class="fas fa-envelope-open-text"></i>
                <span>Contact Messages</span>
            </a>
           <div style="margin-top: 50px; padding: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                <a href="index.php" onclick="window.location.href='index.php'; return false;" 
                    style="display: flex; align-items: center; gap: 15px; padding: 15px 20px; 
                        color: #ff6b6b; text-decoration: none; border-radius: 10px; 
                        background: rgba(255,107,107,0.1); transition: all 0.3s ease;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Back to Site</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <!-- Header -->
        <div class="admin-header">
            <div class="admin-welcome">
                <h1>Admin Dashboard</h1>
                <p>Welcome back, <span id="adminName"><?php echo htmlspecialchars($adminName); ?></span> | <span id="currentTime"></span></p>
            </div>
            <div class="admin-profile">
                <div class="admin-avatar" onclick="toggleAdminDropdown()">
                    <?php echo strtoupper(substr($adminName, 0, 1)); ?>
                </div>
                <div id="adminDropdown" class="admin-dropdown">
                    <div class="admin-dropdown-header">
                        <div class="admin-name"><?php echo htmlspecialchars($adminName); ?></div>
                        <div class="admin-role">Administrator</div>
                    </div>
                    <a href="index.php"><i class="fas fa-home"></i> Back to Site</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>

        <!-- Dashboard Area (Default) -->
        <div id="dashboard" class="content-area active">
            <div class="area-header">
                <h2><i class="fas fa-tachometer-alt"></i> System Overview</h2>
            </div>
            
            <!-- Stats Cards -->
            <div class="admin-stats">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div class="stat-number" id="totalUsers">0</div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-question-circle"></i>
                    <div class="stat-number" id="totalQuizzes">0</div>
                    <div class="stat-label">Total Quizzes</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <div class="stat-number" id="activeUsers">0</div>
                    <div class="stat-label">Active Today</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-percentage"></i>
                    <div class="stat-number" id="avgScore">0%</div>
                    <div class="stat-label">Avg. Quiz Score</div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div style="margin-top: 40px;">
                <h3><i class="fas fa-history"></i> Recent Activity</h3>
                <div id="recentActivity" style="margin-top: 20px; padding: 20px; background: rgba(0,0,0,0.2); border-radius: 10px; color: #a0aec0;">
                    Loading activity...
                </div>
            </div>
        </div>

        <!-- Content Management Area -->
        <div id="content" class="content-area">
            <div class="area-header">
                <h2><i class="fas fa-file-alt"></i> Content Management</h2>
                <button class="action-btn" onclick="showAddContentModal()">
                    <i class="fas fa-plus"></i> Add Content
                </button>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Short Description</th>
                        <th>Type</th>
                        <th>Author</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="contentTable">
                    <!-- Content will be loaded here -->
                </tbody>
            </table>
        </div>

        <!-- Quiz Management Area -->
        <div id="quiz" class="content-area">
            <div class="area-header">
                <h2><i class="fas fa-question-circle"></i> Quiz Management</h2>
                <div>
                    <button class="action-btn" onclick="showAddQuizModal()">
                        <i class="fas fa-plus"></i> Add Question
                    </button>
                </div>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Correct Answer</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="quizTable">
                    <!-- Quiz questions will be loaded here -->
                </tbody>
            </table>
        </div>

        <!-- User Management Area -->
        <div id="users" class="content-area">
            <div class="area-header">
                <h2><i class="fas fa-users"></i> User Management</h2>
                <button class="action-btn" onclick="refreshUsers()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTable">
                    <!-- Users will be loaded here -->
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modals -->
    <div id="addContentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Content</h2>
                <button class="close-modal" onclick="closeModal('addContentModal')">&times;</button>
            </div>
            <form id="contentForm" class="admin-form" action="admin_add_content.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" id="contentTitle" required placeholder="e.g., Zero-Day Vulnerabilities">
                </div>
                <div class="form-group">
                    <label class="form-label">Short Description</label>
                    <textarea class="form-control" name="short_description" id="shortDescription" rows="2" required placeholder="Brief description for the home page card (1-2 sentences)"></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Content Type</label>
                    <select class="form-control" name="type" id="contentType" required>
                        <option value="">Select type</option>
                        <option value="article">Article</option>
                        <option value="tutorial">Tutorial</option>
                        <option value="news">News</option>
                        <option value="guide">Guide</option>
                        <option value="alert">Security Alert</option>
                        <option value="research">Research</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Badge Type</label>
                    <select class="form-control" name="badge_type" id="badgeType" required>
                        <option value="NEW">NEW</option>
                        <option value="TRENDING">TRENDING</option>
                        <option value="ALERT" style="color: #ff4757;">ALERT</option>
                        <option value="GUIDE">GUIDE</option>
                        <option value="RESEARCH">RESEARCH</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Icon Class (Font Awesome)</label>
                    <input type="text" class="form-control" name="icon_class" id="iconClass" required value="fas fa-shield-alt" placeholder="e.g., fas fa-lock, fas fa-bug, fas fa-virus">
                    <small style="color: #a0aec0; font-size: 0.85rem; margin-top: 5px; display: block;">Browse icons at: fontawesome.com/icons</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Content</label>
                    <textarea class="form-control" name="content" id="contentBody" rows="8" required placeholder="Full content with detailed information... (HTML supported)"></textarea>
                </div>
                <button type="submit" class="action-btn" style="width: 100%;">
                    <i class="fas fa-save"></i> Save Content
                </button>
            </form>
        </div>
    </div>

    <div id="addQuizModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Quiz Question</h2>
                <button class="close-modal" onclick="closeModal('addQuizModal')">&times;</button>
            </div>
            <form id="quizForm" class="admin-form" action="admin_add_quiz.php" method="POST">
                <div class="form-group">
                    <label class="form-label">Question</label>
                    <textarea class="form-control" name="question" id="quizQuestion" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Option A</label>
                    <input type="text" class="form-control" name="option_a" id="optionA" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Option B</label>
                    <input type="text" class="form-control" name="option_b" id="optionB" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Option C</label>
                    <input type="text" class="form-control" name="option_c" id="optionC" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Option D</label>
                    <input type="text" class="form-control" name="option_d" id="optionD" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Correct Answer</label>
                    <select class="form-control" name="correct_answer" id="correctAnswer" required>
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                </div>
                <button type="submit" class="action-btn" style="width: 100%;">
                    <i class="fas fa-save"></i> Save Question
                </button>
            </form>
        </div>
    </div>

    <!-- Edit Content Modal -->
    <div id="editContentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Content</h2>
                <button class="close-modal" onclick="closeModal('editContentModal')">&times;</button>
            </div>
            <form id="editContentForm" class="admin-form" action="admin_update_content.php" method="POST">
                <input type="hidden" name="id" id="editContentId">
                <div class="form-group">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" id="editContentTitle" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Short Description</label>
                    <textarea class="form-control" name="short_description" id="editShortDescription" rows="2" required></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Content Type</label>
                    <select class="form-control" name="type" id="editContentType" required>
                        <option value="article">Article</option>
                        <option value="tutorial">Tutorial</option>
                        <option value="news">News</option>
                        <option value="guide">Guide</option>
                        <option value="alert">Security Alert</option>
                        <option value="research">Research</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Badge Type</label>
                    <select class="form-control" name="badge_type" id="editBadgeType" required>
                        <option value="NEW">NEW</option>
                        <option value="TRENDING">TRENDING</option>
                        <option value="ALERT">ALERT</option>
                        <option value="GUIDE">GUIDE</option>
                        <option value="RESEARCH">RESEARCH</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Icon Class (Font Awesome)</label>
                    <input type="text" class="form-control" name="icon_class" id="editIconClass" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Content</label>
                    <textarea class="form-control" name="content" id="editContentBody" rows="8" required></textarea>
                </div>
                <button type="submit" class="action-btn" style="width: 100%;">
                    <i class="fas fa-save"></i> Update Content
                </button>
            </form>
        </div>
    </div>

    <script>
        // Current admin info from PHP session
        const adminName = "<?php echo htmlspecialchars($adminName); ?>";
        document.getElementById('adminName').textContent = adminName;

        // Update current time
        function updateTime() {
            const now = new Date();
            document.getElementById('currentTime').textContent = 
                now.toLocaleString('en-US', { 
                    weekday: 'long',
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
        }
        setInterval(updateTime, 1000);
        updateTime();

        // Navigation between areas
        document.querySelectorAll('.admin-nav-item').forEach(item => {
            item.addEventListener('click', function(e) {
                // Only prevent default for internal navigation (items with data-area)
                const areaId = this.getAttribute('data-area');
                if (!areaId) {
                    // Let external links work normally
                    return;
                }
                
                e.preventDefault();
                
                // Remove active class from all
                document.querySelectorAll('.admin-nav-item').forEach(nav => {
                    nav.classList.remove('active');
                });
                document.querySelectorAll('.content-area').forEach(area => {
                    area.classList.remove('active');
                });
                
                // Add active to clicked
                this.classList.add('active');
                document.getElementById(areaId).classList.add('active');
                
                // Load data for that area
                loadAreaData(areaId);
            });
        });

        // Load data for specific area
        function loadAreaData(areaId) {
            switch(areaId) {
                case 'dashboard':
                    loadDashboardData();
                    break;
                case 'content':
                    loadContentData();
                    break;
                case 'quiz':
                    loadQuizData();
                    break;
                case 'users':
                    loadUsersData();
                    break;
            }
        }

        // Dashboard data - Load from database
        function loadDashboardData() {
            fetch('admin_stats.php')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('totalUsers').textContent = data.total_users;
                    document.getElementById('totalQuizzes').textContent = data.total_quizzes;
                    document.getElementById('activeUsers').textContent = data.active_today;
                    document.getElementById('avgScore').textContent = data.avg_score + '%';
                })
                .catch(error => {
                    console.error('Error loading dashboard stats:', error);
                    document.getElementById('totalUsers').textContent = '0';
                    document.getElementById('totalQuizzes').textContent = '0';
                    document.getElementById('activeUsers').textContent = '0';
                    document.getElementById('avgScore').textContent = '0%';
                });
            
            // Load recent activity
            const activities = [
                'System statistics loaded',
                'Dashboard initialized',
                'Welcome to CyberGuard Admin Panel'
            ];
            
            let html = '<ul style="list-style: none; padding: 0;">';
            activities.forEach(activity => {
                html += `<li style="padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <i class="fas fa-circle" style="color: #00d4ff; font-size: 8px; margin-right: 10px;"></i>
                    ${activity}
                </li>`;
            });
            html += '</ul>';
            document.getElementById('recentActivity').innerHTML = html;
        }

        // Content Management - Load from database
        function loadContentData() {
            fetch('admin_get_data.php?type=content')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('contentTable').innerHTML = html;
                })
                .catch(error => {
                    console.error('Error loading content:', error);
                    document.getElementById('contentTable').innerHTML = '<tr><td colspan="6" style="text-align:center;">Error loading data</td></tr>';
                });
        }

        // Quiz Management - Load from database
        function loadQuizData() {
            fetch('admin_get_data.php?type=quiz')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('quizTable').innerHTML = html;
                })
                .catch(error => {
                    console.error('Error loading quiz:', error);
                    document.getElementById('quizTable').innerHTML = '<tr><td colspan="5" style="text-align:center;">Error loading data</td></tr>';
                });
        }

        // User Management - Load from database
        function loadUsersData() {
            fetch('admin_get_data.php?type=users')
                .then(response => response.text())
                .then(html => {
                    document.getElementById('usersTable').innerHTML = html;
                })
                .catch(error => {
                    console.error('Error loading users:', error);
                    document.getElementById('usersTable').innerHTML = '<tr><td colspan="6" style="text-align:center;">Error loading data</td></tr>';
                });
        }

        // Modal functions
        function showAddContentModal() {
            document.getElementById('addContentModal').style.display = 'flex';
        }

        function showAddQuizModal() {
            document.getElementById('addQuizModal').style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Forms will submit directly to PHP, no JavaScript preventDefault needed

        // Action functions
        function editContent(id) {
            // Fetch content data
            fetch(`admin_api.php?action=get_content&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Populate the edit form
                        document.getElementById('editContentId').value = data.content.id;
                        document.getElementById('editContentTitle').value = data.content.title;
                        document.getElementById('editShortDescription').value = data.content.short_description || '';
                        document.getElementById('editContentType').value = data.content.content_type;
                        document.getElementById('editBadgeType').value = data.content.badge_type || 'NEW';
                        document.getElementById('editIconClass').value = data.content.icon_class || 'fas fa-shield-alt';
                        document.getElementById('editContentBody').value = data.content.content;
                        
                        // Show the modal
                        document.getElementById('editContentModal').style.display = 'flex';
                    } else {
                        alert('Error loading content: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to load content data');
                });
        }

        function deleteContent(id) {
            if (confirm('Are you sure you want to delete this content?')) {
                window.location.href = 'admin_delete.php?type=content&id=' + id;
            }
        }

        function editQuiz(id) {
            alert(`Edit quiz question with ID: ${id}`);
        }

        function deleteQuiz(id) {
            if (confirm('Are you sure you want to delete this question?')) {
                window.location.href = 'admin_delete.php?type=quiz&id=' + id;
            }
        }

        function editUser(id) {
            alert(`Edit user with ID: ${id}`);
        }

        function deleteUser(id) {
            if (confirm('Are you sure you want to delete this user?')) {
                window.location.href = 'admin_delete.php?type=user&id=' + id;
            }
        }

        function toggleUserStatus(id) {
            alert('User status toggle feature coming soon!');
        }

        function refreshData() {
            loadDashboardData();
            alert('Data refreshed!');
        }

        function refreshUsers() {
            loadUsersData();
            alert('Users list refreshed!');
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }

        // Admin Dropdown Toggle
        function toggleAdminDropdown() {
            const dropdown = document.getElementById('adminDropdown');
            dropdown.classList.toggle('show');
        }
        
        // Close dropdown when clicking outside
        window.addEventListener('click', function(event) {
            if (!event.target.matches('.admin-avatar')) {
                const dropdown = document.getElementById('adminDropdown');
                if (dropdown && dropdown.classList.contains('show')) {
                    dropdown.classList.remove('show');
                }
            }
        });
        
        // Initialize
        loadDashboardData();

        // Force "Back to Site" link to work
        setTimeout(function() {
            const backLink = document.querySelector('a[href="index.php"]');
            if (backLink) {
                backLink.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.location.href = 'index.php';
                });
            }
        }, 100);
    </script>
</body>
</html>