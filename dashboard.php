<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$userId = $_SESSION['user_id'];
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
// Set admin initial as 'A', otherwise use first letter of username
$userInitial = $isAdmin ? 'A' : strtoupper(substr($userName, 0, 1));

// Fetch user's quiz results
include 'db_connect.php';
$quizResults = [];
$sql = "SELECT * FROM quiz_results WHERE user_id = '$userId' ORDER BY created_at DESC LIMIT 5";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $quizResults[] = $row;
    }
}

// Calculate average score
$avgScore = 0;
$totalAttempts = 0;
if (!empty($quizResults)) {
    $totalPercentage = 0;
    foreach ($quizResults as $quiz) {
        $totalPercentage += $quiz['percentage'];
    }
    $avgScore = round($totalPercentage / count($quizResults), 2);
    $totalAttempts = count($quizResults);
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberGuard | Dashboard</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00d4ff, #7b2cbf);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
            cursor: pointer;
            border: 2px solid #00d4ff;
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
            transition: all 0.3s ease;
            position: relative;
        }

        .user-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(0, 212, 255, 0.8);
        }

        .user-dropdown {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 50px;
            background: rgba(15, 20, 35, 0.98);
            min-width: 250px;
            box-shadow: 0 8px 30px rgba(0, 212, 255, 0.3);
            border-radius: 10px;
            border: 1px solid rgba(0, 212, 255, 0.3);
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .dropdown-content.show {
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

        .dropdown-header {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(0, 212, 255, 0.2);
        }

        .dropdown-header .user-name {
            color: #00d4ff;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .dropdown-header .user-email {
            color: #a0aec0;
            font-size: 0.85rem;
        }

        .dropdown-content a {
            color: #e2e8f0;
            padding: 12px 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s ease;
        }

        .dropdown-content a:hover {
            background: rgba(0, 212, 255, 0.1);
            color: #00d4ff;
            padding-left: 25px;
        }

        .dropdown-content a i {
            width: 20px;
            text-align: center;
        }

        /* Quiz Results Section Styles */
        .quiz-results-section {
            margin: 30px 0;
        }

        .quiz-results-section .dashboard-card {
            padding-bottom: 0;
        }

        .quiz-stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 20px 0;
            padding: 0 15px;
        }

        .quiz-stat-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 10px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s ease;
        }

        .quiz-stat-box:hover {
            background: rgba(0, 212, 255, 0.1);
            border-color: rgba(0, 212, 255, 0.4);
            transform: translateY(-5px);
        }

        .quiz-stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #00d4ff, #7b2cbf);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .quiz-stat-content h4 {
            margin: 0;
            color: #a0aec0;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .quiz-stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #00d4ff;
            margin-top: 5px;
        }

        .quiz-results-list {
            margin-top: 30px;
        }

        .quiz-results-list h3 {
            color: #00d4ff;
            margin-bottom: 20px;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: 15px;
        }

        .quiz-results-container {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 10px;
        }

        .quiz-results-container::-webkit-scrollbar {
            width: 8px;
        }

        .quiz-results-container::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .quiz-results-container::-webkit-scrollbar-thumb {
            background: rgba(0, 212, 255, 0.3);
            border-radius: 10px;
        }

        .quiz-results-container::-webkit-scrollbar-thumb:hover {
            background: rgba(0, 212, 255, 0.5);
        }

        .quiz-result-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            display: grid;
            grid-template-columns: 180px 1fr 120px;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }

        .quiz-result-item:hover {
            background: rgba(0, 212, 255, 0.05);
            border-color: rgba(0, 212, 255, 0.3);
            transform: translateX(5px);
        }

        .quiz-result-date {
            color: #a0aec0;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .quiz-result-score {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .score-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            border: 3px solid;
        }

        .score-circle.excellent {
            background: rgba(78, 205, 196, 0.1);
            border-color: #4ECDC4;
            color: #4ECDC4;
        }

        .score-circle.good {
            background: rgba(0, 212, 255, 0.1);
            border-color: #00d4ff;
            color: #00d4ff;
        }

        .score-circle.average {
            background: rgba(255, 209, 102, 0.1);
            border-color: #FFD166;
            color: #FFD166;
        }

        .score-circle.poor {
            background: rgba(255, 107, 107, 0.1);
            border-color: #FF6B6B;
            color: #FF6B6B;
        }

        .score-details {
            text-align: left;
        }

        .percentage {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .percentage.excellent {
            color: #4ECDC4;
        }

        .percentage.good {
            color: #00d4ff;
        }

        .percentage.average {
            color: #FFD166;
        }

        .percentage.poor {
            color: #FF6B6B;
        }

        .score-label {
            font-size: 0.85rem;
            color: #a0aec0;
            margin-top: 2px;
        }

        .quiz-result-time {
            color: #a0aec0;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .quiz-action-center {
            text-align: center;
            margin-top: 10px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            background: rgba(15, 20, 35, 0.5);
            padding-bottom: 15px;
        }

        .quiz-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #00d4ff, #7b2cbf);
            color: white;
            padding: 15px 35px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 212, 255, 0.3);
        }

        .quiz-action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.5);
        }

        .no-quiz-results {
            text-align: center;
            padding: 60px 20px;
            color: #a0aec0;
        }

        .no-quiz-results i {
            font-size: 4rem;
            color: #00d4ff;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .no-quiz-results h3 {
            color: white;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .no-quiz-results p {
            margin-bottom: 25px;
            font-size: 1.1rem;
        }

        .quiz-start-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #4ECDC4, #00d4ff);
            color: white;
            padding: 15px 40px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .quiz-start-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(78, 205, 196, 0.4);
        }

        @media (max-width: 768px) {
            .quiz-result-item {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .quiz-result-date,
            .quiz-result-time {
                justify-content: flex-start;
            }

            .quiz-stats-summary {
                grid-template-columns: 1fr;
            }

            .quiz-stat-box {
                flex-direction: row;
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <div class="navbar">
        <div class="container">
            <div class="logo">
                <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                <div class="pulse-dot"></div>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link"><i class="fas fa-home"></i> <span>Home</span></a>
                <a href="password.php" class="nav-link"><i class="fas fa-lock"></i> <span>Password Checker</span></a>
                <a href="scanner.php" class="nav-link"><i class="fas fa-shield-alt"></i> <span>Scanner</span></a>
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
                            <div class="user-email"><?php echo htmlspecialchars($userEmail); ?></div>
                        </div>
                        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> My Dashboard</a>
                        <?php if ($isAdmin): ?>
                            <a href="admin_dashboard.php"><i class="fas fa-user-shield"></i> Admin Panel</a>
                        <?php endif; ?>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="dashboard">
            <!-- Welcome Header -->
            <div class="dashboard-header">
                <div class="welcome-section">
                    <h1><i class="fas fa-home"></i> WELCOME TO CYBERGUARD</h1>
                    <p class="subtitle">Welcome back, <span id="userGreeting"><?php echo htmlspecialchars($userName); ?></span>!</p>
                    <div class="status-indicator">
                        <span class="status-dot active"></span>
                        <span>System Status: <strong>Secure</strong></span>
                    </div>
                </div>
                
                <div class="last-login">
                    <p><i class="fas fa-clock"></i> Last login: <span id="lastLoginTime"><?php echo isset($_SESSION['last_login']) ? date('M d, Y H:i', strtotime($_SESSION['last_login'])) : 'Just now'; ?></span></p>
                </div>
            </div>

            <!-- Quick Welcome Section -->
            <div class="welcome-card">
                <div class="welcome-content">
                    <h2><i class="fas fa-shield-alt"></i> Your Security Hub</h2>
                    <p>This is your cybersecurity control center. From here you can access all security tools and monitor your account protection.</p>
                    
                    <div class="welcome-actions">
                        <a href="password.php" class="action-btn primary">
                            <i class="fas fa-lock"></i> Check Password Strength
                        </a>
                        <button class="action-btn secondary" id="quickScanBtn">
                            <i class="fas fa-shield-check"></i> Quick Security Scan
                        </button>
                    </div>
                </div>
                <div class="welcome-image">
                    <i class="fas fa-shield-virus"></i>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stats-card">
                    <div class="stats-icon blue">
                        <i class="fas fa-shield-check"></i>
                    </div>
                    <div class="stats-content">
                        <h3>Security Score</h3>
                        <div class="stats-value">98%</div>
                        <p class="stats-trend">Excellent</p>
                    </div>
                </div>

                <div class="stats-card">
                    <div class="stats-icon green">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="stats-content">
                        <h3>Password Strength</h3>
                        <div class="stats-value">Strong</div>
                        <p class="stats-trend">Keep it up!</p>
                    </div>
                </div>

                <div class="stats-card">
                    <div class="stats-icon orange">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="stats-content">
                        <h3>Active Sessions</h3>
                        <div class="stats-value">1</div>
                        <p class="stats-trend">This device only</p>
                    </div>
                </div>

                <div class="stats-card">
                    <div class="stats-icon purple">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="stats-content">
                        <h3>Last Scan</h3>
                        <div class="stats-value">Today</div>
                        <p class="stats-trend">No threats found</p>
                    </div>
                </div>
            </div>

            <?php if (!$isAdmin): ?>
            <!-- Quiz Results Section -->
            <div class="quiz-results-section">
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2><i class="fas fa-trophy"></i> YOUR QUIZ PERFORMANCE</h2>
                    </div>
                    
                    <?php if (!empty($quizResults)): ?>
                    <div class="quiz-stats-summary">
                        <div class="quiz-stat-box">
                            <div class="quiz-stat-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="quiz-stat-content">
                                <h4>Average Score</h4>
                                <div class="quiz-stat-value"><?php echo $avgScore; ?>%</div>
                            </div>
                        </div>
                        <div class="quiz-stat-box">
                            <div class="quiz-stat-icon">
                                <i class="fas fa-list-check"></i>
                            </div>
                            <div class="quiz-stat-content">
                                <h4>Total Attempts</h4>
                                <div class="quiz-stat-value"><?php echo $totalAttempts; ?></div>
                            </div>
                        </div>
                        <div class="quiz-stat-box">
                            <div class="quiz-stat-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="quiz-stat-content">
                                <h4>Best Score</h4>
                                <div class="quiz-stat-value">
                                    <?php 
                                    $bestScore = max(array_column($quizResults, 'percentage'));
                                    echo round($bestScore, 2); 
                                    ?>%
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="quiz-results-list">
                        <h3><i class="fas fa-history"></i> Recent Attempts</h3>
                        <div class="quiz-results-container">
                        <?php foreach ($quizResults as $quiz): 
                            $percentage = $quiz['percentage'];
                            $scoreClass = '';
                            $scoreLabel = '';
                            if ($percentage >= 80) {
                                $scoreClass = 'excellent';
                                $scoreLabel = 'Excellent';
                            } elseif ($percentage >= 60) {
                                $scoreClass = 'good';
                                $scoreLabel = 'Good';
                            } elseif ($percentage >= 40) {
                                $scoreClass = 'average';
                                $scoreLabel = 'Average';
                            } else {
                                $scoreClass = 'poor';
                                $scoreLabel = 'Needs Improvement';
                            }
                        ?>
                        <div class="quiz-result-item">
                            <div class="quiz-result-date">
                                <i class="fas fa-calendar-alt"></i>
                                <?php echo date('M d, Y', strtotime($quiz['created_at'])); ?>
                            </div>
                            <div class="quiz-result-score">
                                <div class="score-circle <?php echo $scoreClass; ?>">
                                    <?php echo $quiz['score']; ?>/<?php echo $quiz['total_questions']; ?>
                                </div>
                                <div class="score-details">
                                    <div class="percentage <?php echo $scoreClass; ?>">
                                        <?php echo round($percentage, 2); ?>%
                                    </div>
                                    <div class="score-label"><?php echo $scoreLabel; ?></div>
                                </div>
                            </div>
                            <div class="quiz-result-time">
                                <i class="fas fa-clock"></i>
                                <?php echo isset($quiz['time_taken']) && $quiz['time_taken'] ? $quiz['time_taken'] : '00:00'; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="quiz-action-center">
                        <a href="quiz.php" class="quiz-action-btn">
                            <i class="fas fa-play-circle"></i> Take Another Quiz
                        </a>
                    </div>
                    
                    <?php else: ?>
                    <div class="no-quiz-results">
                        <i class="fas fa-clipboard-question"></i>
                        <h3>No Quiz Attempts Yet</h3>
                        <p>Test your cybersecurity knowledge by taking your first quiz!</p>
                        <a href="quiz.php" class="quiz-start-btn">
                            <i class="fas fa-play-circle"></i> Start Quiz Now
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Main Content -->
            <div class="dashboard-content">
                <!-- Left Column -->
                <div class="dashboard-left">
                    <!-- Quick Actions -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h2><i class="fas fa-bolt"></i> QUICK ACTIONS</h2>
                        </div>
                        <div class="quick-actions">
                            <a href="password.php" class="quick-action">
                                <div class="action-icon">
                                    <i class="fas fa-key"></i>
                                </div>
                                <div class="action-content">
                                    <h4>Password Checker</h4>
                                    <p>Test your password strength</p>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>

                            <?php if (!$isAdmin): ?>
                            <a href="quiz.php" class="quick-action">
                                <div class="action-icon">
                                    <i class="fas fa-question-circle"></i>
                                </div>
                                <div class="action-content">
                                    <h4>Security Quiz</h4>
                                    <p>Test your cybersecurity knowledge</p>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                            <?php endif; ?>

                            <a href="phishing.php" class="quick-action">
                                <div class="action-icon">
                                    <i class="fas fa-fish"></i>
                                </div>
                                <div class="action-content">
                                    <h4>Phishing Guide</h4>
                                    <p>Learn to identify phishing attacks</p>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>

                            <a href="ransomware.php" class="quick-action">
                                <div class="action-icon">
                                    <i class="fas fa-virus"></i>
                                </div>
                                <div class="action-content">
                                    <h4>Ransomware Info</h4>
                                    <p>Protect against ransomware</p>
                                </div>
                                <div class="action-arrow">
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="dashboard-right">
                    <!-- Security Tips -->
                    <div class="dashboard-card">
                        <div class="card-header">
                            <h2><i class="fas fa-lightbulb"></i> SECURITY TIPS</h2>
                        </div>
                        <div class="tips-list">
                            <div class="tip-item">
                                <div class="tip-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Use Strong Passwords</h4>
                                    <p>Combine letters, numbers, and symbols</p>
                                </div>
                            </div>

                            <div class="tip-item">
                                <div class="tip-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Enable 2FA</h4>
                                    <p>Add an extra layer of security</p>
                                </div>
                            </div>

                            <div class="tip-item">
                                <div class="tip-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Regular Updates</h4>
                                    <p>Keep your passwords fresh</p>
                                </div>
                            </div>

                            <div class="tip-item">
                                <div class="tip-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="tip-content">
                                    <h4>Watch for Phishing</h4>
                                    <p>Verify emails and links</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="dashboard-footer">
                <div class="footer-content">
                    <div class="footer-item">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h4>24/7 Protection</h4>
                            <p>Continuous monitoring</p>
                        </div>
                    </div>
                    <div class="footer-item">
                        <i class="fas fa-lock"></i>
                        <div>
                            <h4>Encrypted</h4>
                            <p>256-bit SSL security</p>
                        </div>
                    </div>
                    <div class="footer-item">
                        <i class="fas fa-bolt"></i>
                        <div>
                            <h4>Fast</h4>
                            <p>Real-time analysis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scanning Animation -->
    <div class="scanning-animation">
        <div class="scan-line"></div>
    </div>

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
        
        // Quick scan button
        document.getElementById('quickScanBtn').addEventListener('click', function() {
            const btn = this;
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Scanning...';
            btn.disabled = true;
            
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check"></i> Scan Complete!';
                btn.style.background = 'linear-gradient(90deg, #00ff88, #00d4ff)';
                
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    btn.style.background = '';
                }, 2000);
            }, 2000);
        });
    </script>
</body>
</html>
