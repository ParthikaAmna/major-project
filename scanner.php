<?php 
include 'check_session.php';
require_once 'scanner_functions.php';

// Handle scan request
$scan_results = null;
$scan_error = null;
$scan_summary = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['path'])) {
    $path = trim($_POST['path']);
    $scan_type = isset($_POST['scan_type']) ? $_POST['scan_type'] : 'quick';
    
    // Validate input
    if (!empty($path)) {
        // Perform the scan
        $scanner = new VulnerabilityScanner($path, $scan_type);
        $scan_results = $scanner->scan();
        
        // Generate summary
        $scan_summary = $scanner->getSummary();
        
        // Store in session for reference
        $_SESSION['last_scan'] = [
            'path' => $path,
            'time' => date('Y-m-d H:i:s'),
            'results' => $scan_results
        ];
    } else {
        $scan_error = "Please enter a path to scan";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnerability Scanner | CyberGuard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .user-avatar{width:40px;height:40px;border-radius:50%;background:rgba(15,20,35,0.95);display:flex;align-items:center;justify-content:center;color:#00d4ff;font-weight:700;font-size:1.2rem;font-family:'Orbitron',sans-serif;cursor:pointer;transition:all 0.3s ease;border:2px solid var(--neon-cyan);box-shadow:0 0 20px rgba(0,212,255,0.5)}.user-avatar:hover{transform:scale(1.1);box-shadow:0 0 30px rgba(0,212,255,0.8)}.user-dropdown{position:relative;display:inline-block}.dropdown-content{display:none;position:absolute;right:0;top:50px;background:rgba(15,20,35,0.98);min-width:200px;border:1px solid var(--neon-cyan);border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.5);z-index:1000}.dropdown-content.show{display:block;animation:slideDown 0.3s ease}@keyframes slideDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}.dropdown-header{padding:15px;border-bottom:1px solid rgba(0,212,255,0.2);background:rgba(0,212,255,0.05)}.dropdown-header .user-name{color:var(--neon-cyan);font-weight:600;font-size:1rem;margin-bottom:5px}.dropdown-header .user-email{color:#a0aec0;font-size:0.85rem}.dropdown-content a{color:#fff;padding:12px 20px;text-decoration:none;display:flex;align-items:center;gap:10px;transition:all 0.2s ease}.dropdown-content a:hover{background:rgba(0,212,255,0.1);color:var(--neon-cyan);padding-left:25px}.dropdown-content a i{font-size:1rem}
    </style>
    <style>
        .scanner-content {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 15px;
            padding: 40px;
            margin: 40px 0;
            backdrop-filter: blur(10px);
        }
        
        .warning-banner {
            background: rgba(255, 71, 87, 0.1);
            border-left: 4px solid var(--danger);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .warning-banner strong {
            color: var(--danger);
            display: block;
            margin-bottom: 8px;
        }
        
        .warning-banner p {
            color: var(--text-secondary);
            margin: 0;
        }
        
        .scan-form-group {
            margin-bottom: 25px;
        }
        
        .scan-input {
            width: 100%;
            padding: 15px;
            background: rgba(0, 20, 40, 0.6);
            border: 2px solid var(--glass-border);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .scan-input:focus {
            outline: none;
            border-color: var(--neon-cyan);
            box-shadow: 0 0 15px rgba(0, 255, 255, 0.3);
        }
        
        .scan-options {
            display: flex;
            gap: 30px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        
        .radio-option {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .radio-option input[type="radio"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
        
        .radio-option label {
            color: var(--text-secondary);
            cursor: pointer;
        }
        
        .scan-btn {
            background: linear-gradient(90deg, var(--neon-cyan), var(--neon-blue));
            color: var(--dark-black);
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .scan-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 255, 255, 0.4);
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .summary-card {
            background: rgba(0, 20, 40, 0.5);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 255, 255, 0.2);
        }
        
        .summary-card.total { border-top: 3px solid var(--neon-cyan); }
        .summary-card.high { border-top: 3px solid var(--danger); }
        .summary-card.medium { border-top: 3px solid var(--warning); }
        .summary-card.low { border-top: 3px solid var(--neon-blue); }
        
        .summary-value {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--neon-cyan);
            font-family: 'Orbitron', monospace;
        }
        
        .summary-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
            text-transform: uppercase;
            margin-top: 10px;
        }
        
        .results-section {
            background: rgba(0, 20, 40, 0.5);
            border: 1px solid var(--glass-border);
            border-radius: 12px;
            overflow: hidden;
            margin: 30px 0;
        }
        
        .results-header {
            background: rgba(0, 255, 255, 0.05);
            padding: 20px;
            border-bottom: 1px solid var(--glass-border);
        }
        
        .results-title {
            color: var(--neon-cyan);
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .scan-time {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-top: 5px;
        }
        
        .results-content {
            padding: 20px;
            max-height: 600px;
            overflow-y: auto;
        }
        
        .vuln-item {
            background: rgba(0, 20, 40, 0.4);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        
        .vuln-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(0, 255, 255, 0.2);
        }
        
        .vuln-item.high { border-left: 4px solid var(--danger); }
        .vuln-item.medium { border-left: 4px solid var(--warning); }
        .vuln-item.low { border-left: 4px solid var(--neon-blue); }
        
        .vuln-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .vuln-name {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .severity-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .severity-badge.high { background: var(--danger); color: white; }
        .severity-badge.medium { background: var(--warning); color: var(--dark-black); }
        .severity-badge.low { background: var(--neon-blue); color: white; }
        
        .vuln-description {
            color: var(--text-secondary);
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .vuln-path {
            background: rgba(0, 255, 255, 0.05);
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            font-size: 0.9rem;
            color: var(--neon-cyan);
            margin: 10px 0;
            word-break: break-all;
        }
        
        .vuln-recommendation {
            background: rgba(46, 213, 115, 0.1);
            border-left: 3px solid var(--success);
            padding: 12px;
            border-radius: 5px;
            color: var(--text-secondary);
            margin-top: 10px;
        }
        
        .no-results {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }
        
        .no-results i {
            font-size: 4rem;
            color: var(--success);
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .scanner-content {
                padding: 25px 20px;
            }
            
            .scan-options {
                flex-direction: column;
                gap: 15px;
            }
            
            .summary-grid {
                grid-template-columns: 1fr 1fr;
            }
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
                    
                    <div class="user-dropdown">
                        <div class="user-avatar" onclick="toggleDropdown()">
                            <?php echo $userInitial; ?>
                        </div>
                        <div id="userDropdown" class="dropdown-content">
                            <div class="dropdown-header">
                                <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
                                <div class="user-email"><?php echo htmlspecialchars($_SESSION['user_email']); ?></div>
                            </div>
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
    <div class="hero" style="padding-bottom: 20px;">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="cyber-title">VULNERABILITY <span class="neon-cyan">SCANNER</span></h1>
                    <p class="hero-subtitle">Scan URLs and file paths for security vulnerabilities and misconfigurations</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scanner Content -->
    <div class="container">
        <div class="scanner-content" style="margin-top: 0;">
            <div class="warning-banner">
                <strong><i class="fas fa-exclamation-triangle"></i> Legal Notice</strong>
                <p>Only scan systems you own or have explicit permission to test. Unauthorized scanning may be illegal and unethical.</p>
            </div>

            <form method="POST" action="" id="scanForm">
                <div class="scan-form-group">
                    <input type="text" 
                           name="path" 
                           class="scan-input" 
                           placeholder="Enter URL or file path (e.g., https://example.com or C:\xampp\htdocs)"
                           value="<?php echo isset($_POST['path']) ? htmlspecialchars($_POST['path']) : ''; ?>"
                           required>
                </div>

                <div class="scan-options">
                    <div class="radio-option">
                        <input type="radio" name="scan_type" id="quick" value="quick" <?php echo (!isset($_POST['scan_type']) || $_POST['scan_type'] == 'quick') ? 'checked' : ''; ?>>
                        <label for="quick"><i class="fas fa-bolt"></i> Quick Scan (Common checks)</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" name="scan_type" id="deep" value="deep" <?php echo (isset($_POST['scan_type']) && $_POST['scan_type'] == 'deep') ? 'checked' : ''; ?>>
                        <label for="deep"><i class="fas fa-search-plus"></i> Deep Scan (Thorough + Port scanning)</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" name="scan_type" id="custom" value="custom" <?php echo (isset($_POST['scan_type']) && $_POST['scan_type'] == 'custom') ? 'checked' : ''; ?>>
                        <label for="custom"><i class="fas fa-cog"></i> Custom Scan (Select checks)</label>
                    </div>
                </div>

                <button type="submit" name="submit" class="scan-btn" id="scanBtn">
                    <i class="fas fa-shield-alt"></i> <span>Start Security Scan</span>
                </button>
            </form>

            <?php if ($scan_error): ?>
                <div class="warning-banner" style="margin-top: 20px;">
                    <strong><i class="fas fa-exclamation-circle"></i> Error</strong>
                    <p><?php echo htmlspecialchars($scan_error); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($scan_summary): ?>
            <div class="summary-grid">
                <div class="summary-card total">
                    <div class="summary-value"><?php echo $scan_summary['total']; ?></div>
                    <div class="summary-label">Total Issues</div>
                </div>
                <div class="summary-card high">
                    <div class="summary-value"><?php echo $scan_summary['high']; ?></div>
                    <div class="summary-label">High Severity</div>
                </div>
                <div class="summary-card medium">
                    <div class="summary-value"><?php echo $scan_summary['medium']; ?></div>
                    <div class="summary-label">Medium Severity</div>
                </div>
                <div class="summary-card low">
                    <div class="summary-value"><?php echo $scan_summary['low']; ?></div>
                    <div class="summary-label">Low Severity</div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($scan_results): ?>
            <div class="results-section">
                <div class="results-header">
                    <div>
                        <div class="results-title"><i class="fas fa-chart-bar"></i> Scan Results for: <?php echo htmlspecialchars($_POST['path']); ?></div>
                        <div class="scan-time"><i class="fas fa-clock"></i> Completed: <?php echo date('Y-m-d H:i:s'); ?></div>
                    </div>
                </div>
                <div class="results-content">
                    <?php foreach ($scan_results as $result): ?>
                        <div class="vuln-item <?php echo strtolower($result['severity']); ?>">
                            <div class="vuln-header">
                                <span class="vuln-name"><?php echo htmlspecialchars($result['name']); ?></span>
                                <span class="severity-badge <?php echo strtolower($result['severity']); ?>">
                                    <?php echo $result['severity']; ?>
                                </span>
                            </div>
                            <div class="vuln-description">
                                <?php echo htmlspecialchars($result['description']); ?>
                            </div>
                            <div class="vuln-path">
                                <i class="fas fa-folder"></i> <?php echo htmlspecialchars($result['path'] ?? $_POST['path']); ?>
                            </div>
                            <?php if (isset($result['recommendation'])): ?>
                                <div class="vuln-recommendation">
                                    <i class="fas fa-lightbulb"></i> <strong>Recommendation:</strong> <?php echo htmlspecialchars($result['recommendation']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                <div class="results-section">
                    <div class="results-header">
                        <div class="results-title"><i class="fas fa-chart-bar"></i> Scan Results</div>
                    </div>
                    <div class="results-content">
                        <div class="no-results">
                            <i class="fas fa-check-circle"></i>
                            <h3>No vulnerabilities found!</h3>
                            <p>The scanned path appears to be secure.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer style="text-align: center; padding: 40px 20px; color: var(--text-secondary);">
        <p><i class="fas fa-exclamation-triangle"></i> This tool is for educational and authorized testing purposes only. Use responsibly.</p>
        <p style="margin-top: 10px;">© <?php echo date('Y'); ?> CyberGuard. All rights reserved.</p>
    </footer>

    <script>
        document.getElementById('scanForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('scanBtn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Scanning...</span>';
            btn.disabled = true;
        });

        function toggleDropdown() {
            document.getElementById("userDropdown").classList.toggle("show");
        }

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