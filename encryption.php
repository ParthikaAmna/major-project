<?php include 'check_session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encryption Guide | CyberGuard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .user-avatar{width:40px;height:40px;border-radius:50%;background:rgba(15,20,35,0.95);display:flex;align-items:center;justify-content:center;color:#00d4ff;font-weight:700;font-size:1.2rem;font-family:'Orbitron',sans-serif;cursor:pointer;transition:all 0.3s ease;border:2px solid var(--neon-cyan);box-shadow:0 0 20px rgba(0,212,255,0.5)}.user-avatar:hover{transform:scale(1.1);box-shadow:0 0 30px rgba(0,212,255,0.8)}.user-dropdown{position:relative;display:inline-block}.dropdown-content{display:none;position:absolute;right:0;top:50px;background:rgba(15,20,35,0.98);min-width:200px;border:1px solid var(--neon-cyan);border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.5);z-index:1000}.dropdown-content.show{display:block;animation:slideDown 0.3s ease}@keyframes slideDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}.dropdown-header{padding:15px;border-bottom:1px solid rgba(0,212,255,0.2);background:rgba(0,212,255,0.05)}.dropdown-header .user-name{color:var(--neon-cyan);font-weight:600;font-size:1rem;margin-bottom:5px}.dropdown-header .user-email{color:#a0aec0;font-size:0.85rem}.dropdown-content a{color:#fff;padding:12px 20px;text-decoration:none;display:flex;align-items:center;gap:10px;transition:all 0.2s ease}.dropdown-content a:hover{background:rgba(0,212,255,0.1);color:var(--neon-cyan);padding-left:25px}.dropdown-content a i{font-size:1rem}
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
        
        .algorithm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 25px 0;
        }
        
        .algorithm-card {
            background: rgba(0, 255, 255, 0.05);
            border: 1px solid rgba(0, 255, 255, 0.2);
            border-radius: 10px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .algorithm-card:hover {
            transform: translateY(-5px);
            background: rgba(0, 255, 255, 0.1);
        }
        
        .algorithm-card i {
            color: var(--neon-cyan);
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .algorithm-card h4 {
            color: white;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        
        .algorithm-card p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .algorithm-badge {
            display: inline-block;
            padding: 4px 10px;
            background: rgba(46, 213, 115, 0.2);
            color: var(--success);
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 10px;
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
            
            .algorithm-grid {
                grid-template-columns: 1fr;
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
                    <?php if (!$isAdmin): ?><a href="quiz.php" class="nav-btn"><i class="fas fa-question-circle"></i> <span>Quiz</span></a><?php endif; ?>
                    <?php if ($isAdmin): ?><a href="admin_dashboard.php" class="nav-btn"><i class="fas fa-user-shield"></i> <span>Admin Panel</span></a><?php endif; ?>
                    <div class="user-dropdown"><div class="user-avatar" onclick="toggleDropdown()"><?php echo $userInitial; ?></div><div id="userDropdown" class="dropdown-content"><div class="dropdown-header"><div class="user-name"><?php echo htmlspecialchars($userName); ?></div><div class="user-email"><?php echo htmlspecialchars($_SESSION['user_email']); ?></div></div><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> My Dashboard</a><?php if ($isAdmin): ?><a href="admin_dashboard.php"><i class="fas fa-user-shield"></i> Admin Panel</a><?php endif; ?><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></div></div>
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
                    <h1 class="cyber-title">ENCRYPTION <span class="neon-cyan">METHODS</span></h1>
                    <p class="hero-subtitle">Complete guide to modern encryption techniques, algorithms, and implementation strategies</p>
                                       
                    <div class="hero-stats">
                        <div class="stat">
                            <div class="stat-number">AES-256 </div>
                            <div class="stat-label">Gold Standard</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">2048-bit</div>
                            <div class="stat-label">RSA Security</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">E2EE</div>
                            <div class="stat-label">End-to-End</div>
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
            <!-- What is Encryption -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-question-circle"></i> What is Encryption?</h2>
                <p class="content-text">Encryption is the process of converting plain text into ciphertext using algorithms and cryptographic keys, making data unreadable to unauthorized parties. It's fundamental to modern cybersecurity and privacy protection.</p>
                
                <div class="info-note">
                    <p><strong><i class="fas fa-key"></i> Key Concept:</strong> Encryption protects data confidentiality, while cryptographic hashing ensures data integrity.</p>
                </div>
            </div>
            
            <!-- Types of Encryption -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-layer-group"></i> Types of Encryption</h2>
                
                <h3 style="color: var(--neon-cyan); margin: 25px 0 15px; font-size: 1.4rem;">Symmetric Encryption</h3>
                <p class="content-text">Uses the same key for encryption and decryption. Fast and efficient for large data volumes.</p>
                <ul class="content-list">
                    <li><strong>AES (Advanced Encryption Standard):</strong> 128, 192, or 256-bit keys</li>
                    <li><strong>DES (Data Encryption Standard):</strong> Legacy 56-bit (now obsolete)</li>
                    <li><strong>3DES (Triple DES):</strong> Three rounds of DES encryption</li>
                    <li><strong>Blowfish:</strong> Fast, variable key length</li>
                </ul>
                
                <h3 style="color: var(--neon-cyan); margin: 25px 0 15px; font-size: 1.4rem;">Asymmetric Encryption (Public Key)</h3>
                <p class="content-text">Uses public/private key pairs. More secure but slower than symmetric encryption.</p>
                <ul class="content-list">
                    <li><strong>RSA (Rivest-Shamir-Adleman):</strong> Most widely used</li>
                    <li><strong>ECC (Elliptic Curve Cryptography):</strong> Smaller keys, more efficient</li>
                    <li><strong>Diffie-Hellman:</strong> Key exchange protocol</li>
                    <li><strong>PGP/GPG:</strong> Email and file encryption</li>
                </ul>
            </div>
            
            <!-- Common Algorithms -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-cogs"></i> Common Encryption Algorithms</h2>
                <div class="success-note">
                    <h3><i class="fas fa-star"></i> Modern Recommended Algorithms:</h3>
                </div>
                
                <div class="algorithm-grid">
                    <div class="algorithm-card">
                        <i class="fas fa-shield-alt"></i>
                        <h4>AES-256</h4>
                        <p>Gold standard for symmetric encryption. Used by governments and military worldwide.</p>
                        <span class="algorithm-badge">RECOMMENDED</span>
                    </div>
                    
                    <div class="algorithm-card">
                        <i class="fas fa-lock"></i>
                        <h4>RSA-2048/4096</h4>
                        <p>Secure asymmetric encryption for key exchange and digital signatures.</p>
                        <span class="algorithm-badge">SECURE</span>
                    </div>
                    
                    <div class="algorithm-card">
                        <i class="fas fa-bolt"></i>
                        <h4>ECC-256</h4>
                        <p>Efficient public-key cryptography with smaller keys and faster performance.</p>
                        <span class="algorithm-badge">EFFICIENT</span>
                    </div>
                    
                    <div class="algorithm-card">
                        <i class="fas fa-tachometer-alt"></i>
                        <h4>ChaCha20-Poly1305</h4>
                        <p>Fast stream cipher for high-performance applications and mobile devices.</p>
                        <span class="algorithm-badge">FAST</span>
                    </div>
                </div>
            </div>
            
            <!-- Best Practices -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-check-circle"></i> Encryption Best Practices</h2>
                <ol class="content-list">
                    <li><strong>Data at Rest:</strong> Encrypt stored data (full disk encryption)</li>
                    <li><strong>Data in Transit:</strong> Use TLS/SSL for network communications</li>
                    <li><strong>Key Management:</strong> Secure key storage and rotation</li>
                    <li><strong>End-to-End Encryption:</strong> Protect data throughout its lifecycle</li>
                    <li><strong>Strong Algorithms:</strong> Use modern, tested algorithms</li>
                    <li><strong>Regular Updates:</strong> Keep encryption software updated</li>
                </ol>
            </div>
            
            <!-- Implementation Guide -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-rocket"></i> Implementation Guide</h2>
                
                <h3 style="color: var(--neon-cyan); margin: 25px 0 15px; font-size: 1.4rem;">For Individuals:</h3>
                <ul class="content-list">
                    <li>Use encrypted messaging apps (Signal, WhatsApp)</li>
                    <li>Enable full disk encryption on devices</li>
                    <li>Use VPNs for public Wi-Fi</li>
                    <li>Encrypt sensitive files before cloud storage</li>
                </ul>
                
                <h3 style="color: var(--neon-cyan); margin: 25px 0 15px; font-size: 1.4rem;">For Organizations:</h3>
                <ul class="content-list">
                    <li>Implement TLS 1.3 for all web services</li>
                    <li>Use encrypted databases</li>
                    <li>Implement Hardware Security Modules (HSMs)</li>
                    <li>Encrypt backup and archival data</li>
                    <li>Establish encryption policies and procedures</li>
                </ul>
            </div>
            
            <!-- Common Tools -->
            <div class="content-section">
                <h2 class="content-title"><i class="fas fa-tools"></i> Common Encryption Tools</h2>
                <ul class="content-list">
                    <li><strong>VeraCrypt:</strong> Disk encryption software</li>
                    <li><strong>OpenSSL:</strong> TLS implementation and cryptography toolkit</li>
                    <li><strong>GnuPG:</strong> Open-source PGP implementation</li>
                    <li><strong>BitLocker:</strong> Windows disk encryption</li>
                    <li><strong>FileVault:</strong> macOS disk encryption</li>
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
                        <a href="ransomware.html">Ransomware Guide</a>
                        <a href="phishing.html">Phishing Guide</a>
                    </div>
                    <div class="link-group">
                        <h4>LEARN</h4>
                        <a href="network.html">Network Security</a>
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
    <script>function toggleDropdown(){document.getElementById("userDropdown").classList.toggle("show")}window.onclick=function(e){if(!e.target.matches('.user-avatar')){var d=document.getElementsByClassName("dropdown-content");for(var i=0;i<d.length;i++){var o=d[i];if(o.classList.contains('show')){o.classList.remove('show')}}}}</script>
</body>
</html>
