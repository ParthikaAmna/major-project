<?php 
include 'check_session.php'; 
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberGuard | Cybersecurity Awareness</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* User Avatar Styles */
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(15, 20, 35, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00d4ff;
            font-weight: 700;
            font-size: 1.2rem;
            font-family: 'Orbitron', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid var(--neon-cyan);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
            position: relative;
        }
        
        .user-avatar:hover {
            transform: scale(1.1);
            box-shadow: 0 0 30px rgba(0, 212, 255, 0.8);
        }
        
        .user-dropdown {
            position: relative;
            display: inline-block;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 50px;
            background: rgba(15, 20, 35, 0.98);
            min-width: 200px;
            border: 1px solid var(--neon-cyan);
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            z-index: 1000;
            overflow: hidden;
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
            padding: 15px;
            border-bottom: 1px solid rgba(0, 212, 255, 0.2);
            background: rgba(0, 212, 255, 0.05);
        }
        
        .dropdown-header .user-name {
            color: var(--neon-cyan);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 5px;
        }
        
        .dropdown-header .user-email {
            color: #a0aec0;
            font-size: 0.85rem;
        }
        
        .dropdown-content a {
            color: #fff;
            padding: 12px 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s ease;
        }
        
        .dropdown-content a:hover {
            background: rgba(0, 212, 255, 0.1);
            color: var(--neon-cyan);
            padding-left: 25px;
        }
        
        .dropdown-content a i {
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <!-- Matrix Background Animation -->
    <div class="matrix-bg"></div>
    
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <i class="fas fa-shield-alt"></i>
                <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                <div class="pulse-dot"></div>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link active"><i class="fas fa-home"></i> <span>Home</span></a>
                
                <?php if ($isLoggedIn): ?>
                    <?php if (!$isAdmin): ?>
                        <a href="quiz.php" class="nav-btn"><i class="fas fa-question-circle"></i> <span>Quiz</span></a>
                    <?php endif; ?>
                    <a href="scanner.php" class="nav-btn"><i class="fas fa-shield-alt"></i> <span>Vulnerability Scanner</span></a>
                    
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
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="cyber-title">SECURE YOUR <span class="neon-cyan">DATA</span></h1>
                    <p class="hero-subtitle">In a world of digital threats, protection is not optional. Stay ahead with cutting-edge cybersecurity insights and tools.</p>
                    
                    <div class="search-container">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search cybersecurity topics, threats, solutions...">
                            <button class="search-btn">ANALYZE</button>
                        </div>
                        <div class="search-tags">
                            <a href="ransomware.php" class="nav-btn">Ransomware</a>
                            <a href="phishing.php" class="nav-btn">Phishing</a>
                            <a href="encryption.php" class="nav-btn">Encryption</a>
                            <a href="network.php" class="nav-btn">Network security</a>
                        </div>
                    </div>
                    
                    <div class="hero-stats">
                        <div class="stat">
                            <div class="stat-number" data-count="247">0</div>
                            <div class="stat-label">Threats Blocked</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number" data-count="89">0</div>
                            <div class="stat-label">Active Alerts</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number" data-count="24">0</div>
                            <div class="stat-label">Live Attacks</div>
                        </div>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hacker-silhouette">
                        <!-- Hacker silhouette created with CSS -->
                        <div class="monitor">
                            <div class="screen">
                                <div class="code-line"></div>
                                <div class="code-line"></div>
                                <div class="code-line"></div>
                                <div class="code-line"></div>
                                <div class="cursor"></div>
                            </div>
                        </div>
                        <div class="head"></div>
                        <div class="body"></div>
                        <div class="arm-left"></div>
                        <div class="arm-right"></div>
                    </div>
                    
                    <div class="data-stream">
                        <div class="data-bit">1</div>
                        <div class="data-bit">0</div>
                        <div class="data-bit">1</div>
                        <div class="data-bit">1</div>
                        <div class="data-bit">0</div>
                        <div class="data-bit">0</div>
                        <div class="data-bit">1</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Insights Section -->
    <section class="insights">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">LATEST <span class="neon-cyan">INSIGHTS</span></h2>
                <p class="section-subtitle">Stay updated with the latest cybersecurity news, threats, and protection strategies</p>
            </div>
            
            <div class="insights-grid">
                <?php
                // Fetch dynamic content from database
                $content_query = "SELECT * FROM content WHERE status = 'Published' ORDER BY created_at DESC LIMIT 12";
                $content_result = mysqli_query($conn, $content_query);
                
                if ($content_result && mysqli_num_rows($content_result) > 0) {
                    while ($content_item = mysqli_fetch_assoc($content_result)) {
                        // Skip if slug is empty
                        if (empty($content_item['slug'])) {
                            continue;
                        }
                        
                        // Calculate time ago
                        $created_time = strtotime($content_item['created_at']);
                        $current_time = time();
                        $time_diff = $current_time - $created_time;
                        
                        if ($time_diff < 3600) {
                            $time_ago = floor($time_diff / 60) . ' minutes ago';
                        } elseif ($time_diff < 86400) {
                            $time_ago = floor($time_diff / 3600) . ' hours ago';
                        } else {
                            $time_ago = floor($time_diff / 86400) . ' days ago';
                        }
                        
                        // Generate random read count for display
                        $read_count = number_format(rand(100, 9999) / 10, 1) . 'k';
                        
                        // Set badge class
                        $badge_class = strtolower($content_item['badge_type']) == 'alert' ? 'alert' : '';
                        ?>
                        <div class="insight-card">
                            <div class="card-badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($content_item['badge_type']); ?></div>
                            <div class="card-icon">
                                <i class="<?php echo htmlspecialchars($content_item['icon_class']); ?>"></i>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title"><?php echo htmlspecialchars($content_item['title']); ?></h3>
                                <p class="card-text"><?php echo htmlspecialchars($content_item['short_description']); ?></p>
                                <div class="card-meta">
                                    <span><i class="far fa-clock"></i> <?php echo $time_ago; ?></span>
                                    <span><i class="fas fa-fire"></i> <?php echo $read_count; ?> reads</span>
                                </div>
                            </div>
                            <div class="card-footer">
                                <a href="content.php?slug=<?php echo urlencode($content_item['slug']); ?>" class="card-link">
                                    <?php 
                                    switch(strtolower($content_item['content_type'])) {
                                        case 'tutorial': echo 'START TUTORIAL'; break;
                                        case 'guide': echo 'READ GUIDE'; break;
                                        case 'news': echo 'READ NEWS'; break;
                                        case 'alert': echo 'VIEW ALERT'; break;
                                        case 'research': echo 'EXPLORE RESEARCH'; break;
                                        default: echo 'READ MORE'; break;
                                    }
                                    ?> 
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                            <div class="card-glow"></div>
                        </div>
                        <?php
                    }
                }
                ?>
                
                <!-- Static Cards - Always Display -->
                <!-- Card 1 -->
                <div class="insight-card">
                    <div class="card-badge">TRENDING</div>
                    <div class="card-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Quantum Encryption Breakthrough</h3>
                        <p class="card-text">New quantum-resistant algorithms that could revolutionize data protection against future threats.</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 4 hours ago</span>
                            <span><i class="fas fa-fire"></i> 2.4k reads</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="quantum-analysis.php" class="card-link">READ ANALYSIS <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-glow"></div>
                </div>
                
                <!-- Card 2 -->
                <div class="insight-card">
                    <div class="card-badge alert">ALERT</div>
                    <div class="card-icon">
                        <i class="fas fa-virus"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Global Ransomware Surge</h3>
                        <p class="card-text">New strain targets critical infrastructure across 47 countries. Immediate patch recommended.</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 1 day ago</span>
                            <span><i class="fas fa-fire"></i> 5.7k reads</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="ransomware-alert.php" class="card-link">VIEW THREAT <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-glow"></div>
                </div>
                
                <!-- Card 3 -->
                <div class="insight-card">
                    <div class="card-badge">GUIDE</div>
                    <div class="card-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Mobile Security 2024</h3>
                        <p class="card-text">Complete guide to securing smartphones against the latest spyware and tracking threats.</p>
                        <div class="card-meta">
                            <span><i class="far fa-clock"></i> 2 days ago</span>
                            <span><i class="fas fa-fire"></i> 3.1k reads</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="mobile-security-guide.php" class="card-link">READ GUIDE <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-glow"></div>
                </div>
                
                <!-- Card 4 -->
                <div class="insight-card">
                    <div class="card-badge">RESEARCH</div>
                    <div class="card-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">AI in Cyber Defense</h3>
                        <p class="card-text">How machine learning algorithms are detecting threats 94% faster than traditional methods.</p>
                        <div class="card-meta"> 
                            <span><i class="far fa-clock"></i> 3 days ago</span>
                            <span><i class="fas fa-fire"></i> 4.2k reads</span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="ai-cyber-defense.php" class="card-link">EXPLORE AI <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div class="card-glow"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Follow Us Section -->
    <section class="follow">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">FOLLOW <span class="neon-cyan">OUR EXPERTS</span></h2>
                <p class="section-subtitle">Connect with leading cybersecurity professionals for real-time updates</p>
            </div>
            
            <div class="profiles">
                <!-- Profile 1 -->
                <div class="profile-card">
                    <div class="profile-img">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=cyber1" alt="Alex Morgan">
                        <div class="online-dot"></div>
                    </div>
                    <div class="profile-info">
                        <h3 class="profile-name">Alex Morgan</h3>
                        <p class="profile-title">Chief Security Officer</p>
                        <div class="profile-stats">
                            <span><i class="fas fa-shield-alt"></i> 15 yrs</span>
                            <span><i class="fas fa-users"></i> 42.5k</span>
                        </div>
                    </div>
                    <button class="follow-btn">
                        <i class="fas fa-plus"></i> Follow
                    </button>
                </div>
                
                <!-- Profile 2 -->
                <div class="profile-card">
                    <div class="profile-img">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=cyber2" alt="Dr. Sarah Chen">
                        <div class="online-dot"></div>
                    </div>
                    <div class="profile-info">
                        <h3 class="profile-name">Dr. Sarah Chen</h3>
                        <p class="profile-title">Threat Intelligence Lead</p>
                        <div class="profile-stats">
                            <span><i class="fas fa-shield-alt"></i> 12 yrs</span>
                            <span><i class="fas fa-users"></i> 38.1k</span>
                        </div>
                    </div>
                    <button class="follow-btn">
                        <i class="fas fa-plus"></i> Follow
                    </button>
                </div>
                
                <!-- Profile 3 -->
                <div class="profile-card">
                    <div class="profile-img">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=cyber3" alt="Marcus Johnson">
                        <div class="online-dot"></div>
                    </div>
                    <div class="profile-info">
                        <h3 class="profile-name">Marcus Johnson</h3>
                        <p class="profile-title">Ethical Hacker</p>
                        <div class="profile-stats">
                            <span><i class="fas fa-shield-alt"></i> 8 yrs</span>
                            <span><i class="fas fa-users"></i> 67.3k</span>
                        </div>
                    </div>
                    <button class="follow-btn">
                        <i class="fas fa-plus"></i> Follow
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <div class="logo">
                        <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                    </div>
                    <p class="footer-tagline">Advanced Cybersecurity Awareness Platform</p>
                </div>
                
                <div class="footer-links">
                    <div class="link-group">
                        <h4>PROTECTION</h4>
                        <a href="encryption.php">Encryption Tools</a>
                    </div>
                    <div class="link-group">
                        <h4>LEARN</h4>
                        <a href="network.php">Security Guides</a>
                    </div>
                    <div class="link-group">
                        <h4>COMMUNITY</h4>
                        <a href="contact.html">Contact Us</a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="copyright">
                    <p><i class="far fa-copyright"></i> 2024 <span class="neon-cyan">CYBERSECURITY</span> AWARENESS PLATFORM. ALL RIGHTS SECURED.</p>
                </div>
                
                <div class="security-badge">
                    <i class="fas fa-shield-check"></i>
                    <span>ENCRYPTED CONNECTION</span>
                    <div class="secure-pulse"></div>
                </div>
            </div>
        </div>
    </footer>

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
