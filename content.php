<?php 
include 'check_session.php'; 
include 'db_connect.php';

// Get content by slug
$slug = isset($_GET['slug']) ? mysqli_real_escape_string($conn, $_GET['slug']) : '';

if (empty($slug)) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM content WHERE slug = '$slug' AND status = 'Published'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$content_data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($content_data['title']); ?> | CyberGuard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .user-avatar{width:40px;height:40px;border-radius:50%;background:rgba(15,20,35,0.95);display:flex;align-items:center;justify-content:center;color:#00d4ff;font-weight:700;font-size:1.2rem;font-family:'Orbitron',sans-serif;cursor:pointer;transition:all 0.3s ease;border:2px solid var(--neon-cyan);box-shadow:0 0 20px rgba(0,212,255,0.5)}.user-avatar:hover{transform:scale(1.1);box-shadow:0 0 30px rgba(0,212,255,0.8)}.user-dropdown{position:relative;display:inline-block}.dropdown-content{display:none;position:absolute;right:0;top:50px;background:rgba(15,20,35,0.98);min-width:200px;border:1px solid var(--neon-cyan);border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.5);z-index:1000}.dropdown-content.show{display:block;animation:slideDown 0.3s ease}@keyframes slideDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}.dropdown-header{padding:15px;border-bottom:1px solid rgba(0,212,255,0.2);background:rgba(0,212,255,0.05)}.dropdown-header .user-name{color:var(--neon-cyan);font-weight:600;font-size:1rem;margin-bottom:5px}.dropdown-header .user-email{color:#a0aec0;font-size:0.85rem}.dropdown-content a{color:#fff;padding:12px 20px;text-decoration:none;display:flex;align-items:center;gap:10px;transition:all 0.2s ease}.dropdown-content a:hover{background:rgba(0,212,255,0.1);color:var(--neon-cyan);padding-left:25px}.dropdown-content a i{font-size:1rem}
    </style>
    <style>
        .knowledge-content {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 40px;
            margin: 40px 0;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }
        
        .knowledge-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-blue));
        }
        
        .content-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .content-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .content-title {
            color: var(--neon-cyan);
            font-size: 1.8rem;
            margin-bottom: 20px;
            font-family: 'Orbitron', monospace;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .content-text {
            color: var(--text-secondary);
            line-height: 1.8;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }
        
        .content-header {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 30px 40px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .content-icon {
            font-size: 3rem;
            color: var(--neon-cyan);
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.6);
        }
        
        .content-header-text h1 {
            color: var(--neon-cyan);
            font-family: 'Orbitron', monospace;
            font-size: 3rem;
            margin-bottom: 10px;
        }
        
        .content-meta {
            color: var(--text-secondary);
            font-size: 0.9rem;
            display: flex;
            gap: 20px;
        }
        
        .content-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .main-content-area {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 40px;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }
        
        .main-content-area::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-blue));
        }
        
        .main-content-area h2 {
            color: var(--neon-blue);
            font-size: 2.2rem;
            margin-bottom: 20px;
            margin-top: 30px;
            font-family: 'Orbitron', monospace;
            text-shadow: 0 0 10px rgba(99, 102, 241, 0.5);
            font-weight: 700;
        }
        
        .main-content-area h3 {
            color: var(--neon-cyan);
            font-size: 1.7rem;
            margin-bottom: 15px;
            margin-top: 25px;
            font-weight: 600;
            text-shadow: 0 0 8px rgba(0, 212, 255, 0.4);
        }
        
        .main-content-area h4 {
            color: var(--neon-blue);
            font-size: 1.2rem;
            margin-bottom: 12px;
            margin-top: 20px;
            font-weight: 600;
        }
        
        .main-content-area p {
            color: var(--text-secondary);
            line-height: 1.8;
            font-size: 1.15rem;
            margin-bottom: 20px;
        }
        
        .main-content-area ul,
        .main-content-area ol {
            color: var(--text-secondary);
            line-height: 1.8;
            font-size: 1.15rem;
            margin-bottom: 20px;
            padding-left: 30px;
        }
        
        .main-content-area li {
            margin-bottom: 10px;
        }
        
        .main-content-area strong {
            color: var(--neon-cyan);
        }
        
        .main-content-area code {
            background: rgba(0, 212, 255, 0.1);
            padding: 2px 8px;
            border-radius: 4px;
            color: var(--neon-cyan);
            font-family: 'Courier New', monospace;
        }
        
        .main-content-area blockquote {
            border-left: 4px solid var(--neon-cyan);
            padding-left: 20px;
            margin: 20px 0;
            font-style: italic;
            color: var(--text-secondary);
        }
        
        .back-home-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-blue));
            color: var(--dark-black);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 40px;
            transition: all 0.3s;
        }
        
        .back-home-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 255, 255, 0.3);
        }
    </style>
</head>
<body>
    <!-- Matrix Background Animation -->
    <div class="matrix-bg"></div>
    
    <!-- Navigation -->
    <div class="navbar">
        <div class="container">
            <div class="logo">
                <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                <div class="pulse-dot"></div>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link"><i class="fas fa-home"></i> <span>Home</span></a>
                
                <?php if ($isLoggedIn): ?>
                    <?php if (!$isAdmin): ?>
                        <a href="quiz.php" class="nav-btn"><i class="fas fa-question-circle"></i> <span>Quiz</span></a>
                    <?php endif; ?>
                    
                    <?php if ($isAdmin): ?>
                        <a href="admin_dashboard.php" class="nav-btn"><i class="fas fa-user-shield"></i> <span>Admin Panel</span></a>
                    <?php endif; ?>
                    
                    <div class="user-dropdown">
                        <div class="user-avatar" onclick="toggleDropdown()">
                            <?php echo $userInitial; ?>
                        </div>
                        <div id="userDropdown" class="dropdown-content">
                            <div class="dropdown-header">
                                <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
                                <div class="user-email"><?php echo htmlspecialchars($_SESSION['user_email']); ?></div>
                            </div>
                            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> My Dashboard</a>
                            <?php if ($isAdmin): ?>
                                <a href="admin_dashboard.php"><i class="fas fa-user-shield"></i> Admin Panel</a>
                            <?php endif; ?>
                            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.html" class="nav-btn"><i class="fas fa-sign-in-alt"></i> <span>Login</span></a>
                    <a href="register.html" class="nav-btn"><i class="fas fa-user-plus"></i> <span>Register</span></a>
                    <a href="quiz.php" class="nav-btn"><i class="fas fa-question-circle"></i> <span>Quiz</span></a>
                <?php endif; ?>
            </div>
            
            <button class="menu-toggle">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </button>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <div class="content-header">
                <i class="<?php echo htmlspecialchars($content_data['icon_class']); ?> content-icon"></i>
                <div class="content-header-text">
                    <h1><?php echo htmlspecialchars($content_data['title']); ?></h1>
                    <div class="content-meta">
                        <span><i class="fas fa-tag"></i> <?php echo htmlspecialchars($content_data['content_type']); ?></span>
                        <span><i class="far fa-clock"></i> <?php echo date('M d, Y', strtotime($content_data['created_at'])); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="main-content-area">
                <?php 
                // Display content - process for better formatting
                $content = $content_data['content'];
                
                // Check if content contains HTML tags
                if (strip_tags($content) != $content) {
                    // Contains HTML tags, display as-is
                    echo $content;
                } else {
                    // Plain text - convert to formatted HTML
                    $content = htmlspecialchars($content);
                    
                    // Convert markdown-style headers to HTML
                    // ## Header -> <h2>Header</h2>
                    $content = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $content);
                    // ### Header -> <h3>Header</h3>
                    $content = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $content);
                    
                    // Convert **bold** to <strong>
                    $content = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $content);
                    
                    // Convert newlines to <br>, except before/after headers
                    $content = nl2br($content);
                    
                    echo $content;
                }
                ?>
            </div>
            
            <div style="margin-top: 30px; text-align: center;">
                <a href="index.php" class="nav-btn" style="display: inline-block; text-decoration: none;">
                    <i class="fas fa-arrow-left"></i> <span>Back to Home</span>
                </a>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
    <script>
        // Toggle dropdown menu
        function toggleDropdown() {
            document.getElementById("userDropdown").classList.toggle("show");
        }
        
        // Close dropdown when clicking outside
        window.onclick = function(event) {
            if (!event.target.matches('.user-avatar')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>
</body>
</html>
