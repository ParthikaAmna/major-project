<?php include 'check_session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ransomware Guide | CyberGuard</title>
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
        
        .content-list {
            padding-left: 30px;
            margin: 20px 0;
        }
        
        .content-list li {
            color: var(--text-secondary);
            margin-bottom: 15px;
            line-height: 1.8;
        }
        
        /* Style for ordered lists (numbers) */
        ol.content-list {
            list-style-type: decimal;
            padding-left: 30px;
        }
        
        ol.content-list li {
            padding-left: 10px;
        }
        
        ol.content-list li::marker {
            color: var(--neon-cyan);
            font-weight: bold;
            font-size: 1.1em;
        }
        
        /* Style for unordered lists (bullets) */
        ul.content-list {
            list-style-type: none;
            padding-left: 25px;
        }
        
        ul.content-list li {
            position: relative;
        }
        
        ul.content-list li::before {
            content: '▸';
            color: var(--neon-cyan);
            position: absolute;
            left: -20px;
            font-size: 1.1em;
        }
        
        .info-note {
            background: rgba(0, 255, 255, 0.1);
            border-left: 4px solid var(--neon-cyan);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .warning-note {
            background: rgba(255, 71, 87, 0.1);
            border-left: 4px solid var(--danger);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        
        .success-note {
            background: rgba(46, 213, 115, 0.1);
            border-left: 4px solid var(--success);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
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
        
        .tag-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }
        
        .content-tag {
            padding: 8px 16px;
            background: rgba(0, 255, 255, 0.1);
            border: 1px solid rgba(0, 255, 255, 0.2);
            border-radius: 20px;
            color: var(--neon-cyan);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        @media (max-width: 768px) {
            .knowledge-content {
                padding: 25px 20px;
            }
            
            .content-title {
                font-size: 1.5rem;
            }
            
            .content-text {
                font-size: 1rem;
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
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1 class="cyber-title">RANSOMWARE <span class="neon-cyan">GUIDE</span></h1>
                    <p class="hero-subtitle">Complete understanding of ransomware attacks, prevention methods, and recovery strategies</p>
                                     
                    <div class="hero-stats">
                        <div class="stat">
                            <div class="stat-number">91%</div>
                            <div class="stat-label">Attack via Email</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">$ 20M+</div>
                            <div class="stat-label">Average Cost</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">48hrs</div>
                            <div class="stat-label">Response Time</div>
                        </div>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <div class="hacker-silhouette">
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
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="knowledge-content">
            <!-- What is Ransomware -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-question-circle"></i> What is Ransomware?</h2>
                <p class="content-text">Imagine: You lock your phone with a password. Someone else changes the password and says:
                     "Give me money, then I'll tell you the new password"</p>
                <p class="content-text"> That's ransomware! </p>
                
                <div class="info-note">
                    <p><strong><i class="fas fa-info-circle"></i> Did You Know?</strong> The first ransomware attack was recorded in 1989, known as the "AIDS Trojan" or "PC Cyborg."</p>
                </div>
            </div>
            
            <!-- How Ransomware Works -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-cogs"></i> How Ransomware Works</h2>
                <ol class="content-list">
                    <li><strong>Infection:</strong> Ransomware enters systems through phishing emails, malicious downloads, or exploiting vulnerabilities</li>
                    <li><strong>Encryption:</strong> Encrypts files using strong encryption algorithms</li>
                    <li><strong>Ransom Note:</strong> Displays instructions for payment</li>
                    <li><strong>Payment Demand:</strong> Usually demands cryptocurrency payment</li>
                    <li><strong>Decryption:</strong> Promises decryption key after payment (not guaranteed)</li>
                </ol>
            </div>
            
            <!-- Types of Ransomware -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-layer-group"></i> Types of Ransomware</h2>
                <ul class="content-list">
                    <li><strong>Crypto Ransomware:</strong> Encrypts files and demands ransom for decryption key </li>
                    <li><strong>Locker Ransomware:</strong> Locks users out of their devices </li>
                    <li><strong>Scareware:</strong> Fake software claiming to have found problems </li>
                    <li><strong>Doxware/Leakware:</strong> Threatens to publish sensitive data </li>
                </ul>
            </div>
            
            <!-- Prevention -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-shield-alt"></i> How to Prevent Ransomware Attacks</h2>
                <div class="success-note">
                    <h3><i class="fas fa-check-circle"></i> Prevention Checklist:</h3>
                    <ul class="content-list">
                        <li>Regularly back up important data (follow 3-2-1 rule)</li>
                        <li>Keep all software updated with latest security patches</li>
                        <li>Use reputable antivirus/anti-malware software</li>
                        <li>Implement email filtering for phishing attempts</li>
                        <li>Educate employees about cybersecurity risks</li>
                        <li>Use strong, unique passwords and enable 2FA</li>
                        <li>Restrict user permissions (principle of least privilege)</li>
                    </ul>
                </div>
            </div>
            
            <!-- What to Do If Infected -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-exclamation-triangle"></i> What to Do If Infected</h2>
                <div class="warning-note">
                    <h3><i class="fas fa-skull-crossbones"></i> Important: Never Pay the Ransom!</h3>
                    <p>Paying doesn't guarantee file recovery and funds criminal activities.</p>
                </div>
                
                <ol class="content-list">
                    <li>Isolate infected systems immediately</li>
                    <li>Disconnect from networks and Wi-Fi</li>
                    <li>Identify the ransomware variant</li>
                    <li>Report to authorities (FBI, local law enforcement)</li>
                    <li>Check for available decryption tools (No More Ransom project)</li>
                    <li>Restore systems from clean backups</li>
                    <li>Conduct security audit and strengthen defenses</li>
                </ol>
            </div>
            
            <!-- Recovery Solutions -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-medkit"></i> Recovery Solutions</h2>
                <ul class="content-list">
                    <li><strong>Backup Restoration:</strong> Use offline or cloud backups</li>
                    <li><strong>Decryption Tools:</strong> Free tools available for some variants</li>
                    <li><strong>System Re-imaging:</strong> Complete system wipe and reinstall</li>
                    <li><strong>Professional Help:</strong> Consult cybersecurity experts</li>
                </ul>
            </div>
            
            <a href="index.php" class="back-home-btn">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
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
                        <a href="encryption.html">Encryption Tools</a>
                        <a href="network.html">Network Security</a>
                    </div>
                    <div class="link-group">
                        <h4>LEARN</h4>
                        <a href="phishing.html">Phishing Guide</a>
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
    </div>
    
    <script>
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
