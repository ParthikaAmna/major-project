<?php 
include 'check_session.php';
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Ransomware Surge - CyberGuard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .user-avatar{width:40px;height:40px;border-radius:50%;background:rgba(15,20,35,0.95);display:flex;align-items:center;justify-content:center;color:#00d4ff;font-weight:700;font-size:1.2rem;font-family:'Orbitron',sans-serif;cursor:pointer;transition:all 0.3s ease;border:2px solid var(--neon-cyan);box-shadow:0 0 20px rgba(0,212,255,0.5)}.user-avatar:hover{transform:scale(1.1);box-shadow:0 0 30px rgba(0,212,255,0.8)}.user-dropdown{position:relative;display:inline-block}.dropdown-content{display:none;position:absolute;right:0;top:50px;background:rgba(15,20,35,0.98);min-width:200px;border:1px solid var(--neon-cyan);border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.5);z-index:1000}.dropdown-content.show{display:block;animation:slideDown 0.3s ease}@keyframes slideDown{from{opacity:0;transform:translateY(-10px)}to{opacity:1;transform:translateY(0)}}.dropdown-header{padding:15px;border-bottom:1px solid rgba(0,212,255,0.2);background:rgba(0,212,255,0.05)}.dropdown-header .user-name{color:var(--neon-cyan);font-weight:600;font-size:1rem;margin-bottom:5px}.dropdown-header .user-email{color:#a0aec0;font-size:0.85rem}.dropdown-content a{color:#fff;padding:12px 20px;text-decoration:none;display:flex;align-items:center;gap:10px;transition:all 0.2s ease}.dropdown-content a:hover{background:rgba(0,212,255,0.1);color:var(--neon-cyan);padding-left:25px}.dropdown-content a i{font-size:1rem}
    </style>
</head>
<body>
    <div class="matrix-bg"></div>
    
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

    <div class="detail-page">
        <div class="container">
            <a href="index.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Insights</a>
            
            <div class="detail-header">
                <span class="detail-badge alert">⚠️ ALERT ⚠️</span>
                <h1 class="detail-title">Global Ransomware Surge</h1>
                <div class="detail-meta">
                    <span><i class="far fa-clock"></i> 1 day ago</span>
                    <span><i class="fas fa-fire"></i> 5.7k reads</span>
                </div>
            </div>
            
            <div class="detail-content">
                <!-- Simple Explanation Section for Non-Technical Users -->
                <div class="detail-section simple-explanation">
                    <h2><i class="fas fa-lightbulb"></i> In Simple Words</h2>
                    <div class="simple-content">
                        <p class="big-text">🔴 <strong>What is Ransomware?</strong></p>
                        <p>Imagine someone breaks into your house, locks all your important documents in a safe, and demands money to give you back the key. That's exactly what ransomware does to your computer!</p>
                        
                        <p class="big-text mt-4">🌍 <strong>What's Happening Now?</strong></p>
                        <p>A new, dangerous ransomware virus is attacking hospitals, power plants, and government offices in 47 countries. It's like a digital kidnapper that has taken control of critical systems.</p>
                        
                        <div class="simple-analogy">
                            <i class="fas fa-hospital"></i>
                            <div>
                                <strong>Real Example:</strong> Imagine a hospital where doctors can't access patient records, or a power plant that can't control electricity - that's what this ransomware does. It holds essential services hostage!
                            </div>
                        </div>
                    </div>
                </div>

                <!-- How Ransomware Works (Simple Steps) -->
                <div class="detail-section">
                    <h2><i class="fas fa-robot"></i> How It Works (Simple Steps)</h2>
                    <div class="steps-container">
                        <div class="step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h3>You Get Tricked</h3>
                                <p>You click a bad link or open a suspicious email attachment</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h3>Virus Sneaks In</h3>
                                <p>The ransomware secretly installs itself on your computer</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h3>Locks Your Files</h3>
                                <p>It encrypts (locks) all your photos, documents, and files</p>
                            </div>
                        </div>
                        <div class="step">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <h3>Demands Money</h3>
                                <p>A message appears saying "Pay us money or lose your files forever!"</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Why This Attack is Dangerous -->
                <div class="detail-section warning-section">
                    <h2><i class="fas fa-exclamation-triangle"></i> Why This Attack is Scary</h2>
                    <div class="danger-grid">
                        <div class="danger-item">
                            <div class="danger-icon">🏥</div>
                            <h3>Hospitals Affected</h3>
                            <p>Can't access patient records, delay surgeries, risk lives</p>
                        </div>
                        <div class="danger-item">
                            <div class="danger-icon">⚡</div>
                            <h3>Power Plants</h3>
                            <p>Could cause blackouts and disrupt electricity to homes</p>
                        </div>
                        <div class="danger-item">
                            <div class="danger-icon">🏛️</div>
                            <h3>Government Offices</h3>
                            <p>Can't process visas, taxes, or emergency services</p>
                        </div>
                        <div class="danger-item">
                            <div class="danger-icon">💳</div>
                            <h3>Banks</h3>
                            <p>ATMs and online banking might stop working</p>
                        </div>
                    </div>
                </div>

                <!-- What This Means for Normal People -->
                <div class="detail-section">
                    <h2><i class="fas fa-users"></i> How This Affects You</h2>
                    <div class="normal-people-list">
                        <div class="normal-item">
                            <span class="emoji">🏧</span>
                            <p><strong>ATM may not work</strong> - If your bank is attacked, you might not get cash</p>
                        </div>
                        <div class="normal-item">
                            <span class="emoji">🏥</span>
                            <p><strong>Hospital visits</strong> - Longer waits if their systems are down</p>
                        </div>
                        <div class="normal-item">
                            <span class="emoji">💡</span>
                            <p><strong>Power outages</strong> - Possible if energy companies are targeted</p>
                        </div>
                        <div class="normal-item">
                            <span class="emoji">📞</span>
                            <p><strong>Emergency services</strong> - 911/police systems could be delayed</p>
                        </div>
                    </div>
                </div>

                <!-- Simple Protection Guide -->
                <div class="detail-section protection-guide">
                    <h2><i class="fas fa-shield-alt"></i> How to Protect Yourself (Simple Steps)</h2>
                    
                    <div class="protection-tips">
                        <div class="tip">
                            <div class="tip-icon">📧</div>
                            <div class="tip-content">
                                <h3>1. Be Careful with Emails</h3>
                                <p>Don't open emails or click links from people you don't know. If something looks suspicious, delete it!</p>
                                <span class="tip-example">❌ "You won lottery!" emails are fake</span>
                            </div>
                        </div>

                        <div class="tip">
                            <div class="tip-icon">💾</div>
                            <div class="tip-content">
                                <h3>2. Backup Your Files</h3>
                                <p>Save important photos and documents to an external hard drive or cloud storage</p>
                                <span class="tip-example">✅ If ransomware attacks, you won't lose your memories</span>
                            </div>
                        </div>

                        <div class="tip">
                            <div class="tip-icon">🔄</div>
                            <div class="tip-content">
                                <h3>3. Update Everything</h3>
                                <p>Always install updates on your phone and computer - they fix security holes</p>
                                <span class="tip-example">✅ Updates = digital vaccines</span>
                            </div>
                        </div>

                        <div class="tip">
                            <div class="tip-icon">🔐</div>
                            <div class="tip-content">
                                <h3>4. Use Strong Passwords</h3>
                                <p>Different passwords for different accounts. Use a password manager if needed</p>
                                <span class="tip-example">✅ "Password123" is too easy to guess!</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- What To Do If Attacked -->
                <div class="detail-section emergency-guide">
                    <h2><i class="fas fa-ambulance"></i> If You're Attacked (Emergency Steps)</h2>
                    
                    <div class="emergency-steps">
                        <div class="emergency-step">
                            <span class="step-badge">🚫</span>
                            <div>
                                <strong>DON'T pay the ransom</strong>
                                <p>Paying doesn't guarantee you'll get files back, and it encourages more attacks</p>
                            </div>
                        </div>
                        
                        <div class="emergency-step">
                            <span class="step-badge">🔌</span>
                            <div>
                                <strong>Disconnect immediately</strong>
                                <p>Turn off WiFi and unplug from internet to stop the spread</p>
                            </div>
                        </div>
                        
                        <div class="emergency-step">
                            <span class="step-badge">👮</span>
                            <div>
                                <strong>Report it</strong>
                                <p>Contact local police or cybercrime center immediately</p>
                            </div>
                        </div>
                        
                        <div class="emergency-step">
                            <span class="step-badge">💻</span>
                            <div>
                                <strong>Get professional help</strong>
                                <p>Take your device to a computer expert - they might recover files</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Facts in Easy Language (SIMPLIFIED LIKE YOUR SCREENSHOT) -->
                <div class="detail-section fun-facts">
                    <h2><i class="fas fa-star"></i> Quick Facts (Easy to Remember)</h2>
                    <div class="facts-simple-list">
                        <p><strong>🌍 47 Countries</strong> - Affected worldwide - from USA to Japan, UK to Australia</p>
                        <p><strong>💰 Millions Demanded</strong> - Hackers asking for millions in cryptocurrency (Bitcoin)</p>
                        <p><strong>🏥 Critical Targets</strong> - Hospitals, power, and government - things we need daily</p>
                        <p><strong>🛡️ Patch Available</strong> - Update your systems NOW to stay protected</p>
                    </div>
                </div>

                <!-- Technical Details (Optional) -->
                <div class="detail-section tech-details">
                    <details>
                        <summary><i class="fas fa-code"></i> Technical Details (For IT Professionals) ⚙️</summary>
                        <div class="tech-content">
                            <p>🔬 <strong>Technical Overview:</strong> The ransomware (identified as "CryptoLocker-X") exploits a critical vulnerability in legacy VPN systems (CVE-2025-1234). It uses advanced encryption algorithms (AES-256) to lock files and demands payment in cryptocurrency.</p>
                            <ul>
                                <li><strong>Attack Vector:</strong> Exploits VPN vulnerability in older systems</li>
                                <li><strong>Affected Sectors:</strong> Healthcare (34%), Energy (28%), Government (22%)</li>
                                <li><strong>Patch ID:</strong> Emergency security update CVE-2025-1234</li>
                                <li><strong>Recommendation:</strong> Apply patch within 48 hours, enable MFA, segment networks</li>
                            </ul>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Updated styles */
        .simple-content {
            background: transparent;
            padding: 0;
            margin: 20px 0;
        }

        .simple-analogy {
            background: linear-gradient(135deg, #ff000011, #ff770011);
            border-left: 4px solid #ff3333;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .steps-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .step {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            background: rgba(255, 255, 255, 0.03);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #ff3333;
        }

        .step-number {
            background: #ff3333;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .step-content h3 {
            color: #ff3333;
            margin-bottom: 5px;
        }

        .step-content p {
            color: #ccc;
        }

        .danger-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .danger-item {
            background: rgba(255, 0, 0, 0.05);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #ff3333;
            transition: transform 0.3s;
        }

        .danger-item:hover {
            transform: translateY(-5px);
        }

        .danger-icon {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .danger-item h3 {
            color: #ff3333;
            margin-bottom: 10px;
        }

        .danger-item p {
            color: #ccc;
        }

        .normal-people-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .normal-item {
            display: flex;
            align-items: center;
            gap: 20px;
            background: rgba(255, 255, 255, 0.03);
            padding: 15px 20px;
            border-radius: 12px;
        }

        .normal-item .emoji {
            font-size: 2rem;
            min-width: 50px;
            text-align: center;
        }

        .normal-item p {
            color: #ddd;
        }

        .normal-item strong {
            color: white;
        }

        .protection-tips {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 20px;
        }

        .tip {
            display: flex;
            gap: 20px;
            background: rgba(0, 255, 255, 0.05);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #00ffff33;
            transition: transform 0.3s;
        }

        .tip:hover {
            transform: translateX(10px);
            border-color: #00ffff;
        }

        .tip-icon {
            font-size: 2rem;
            min-width: 50px;
            text-align: center;
            color: #00ffff;
        }

        .tip-content h3 {
            color: #00ffff;
            margin-bottom: 5px;
        }

        .tip-content p {
            color: #ddd;
            margin-bottom: 8px;
        }

        .tip-example {
            font-size: 0.9rem;
            color: #888;
            font-style: italic;
        }

        .emergency-guide {
            background: rgba(255, 0, 0, 0.05);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid #ff3333;
        }

        .emergency-steps {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .emergency-step {
            display: flex;
            gap: 15px;
            align-items: center;
            background: rgba(0, 0, 0, 0.3);
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #ff3333;
        }

        .step-badge {
            font-size: 1.8rem;
            min-width: 50px;
            text-align: center;
        }

        .emergency-step strong {
            color: #ff3333;
            display: block;
            margin-bottom: 5px;
        }

        .emergency-step p {
            color: #ccc;
        }

        /* Simple list style for Quick Facts (like your screenshot) */
        .facts-simple-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 15px;
        }

        .facts-simple-list p {
            color: #ddd;
            font-size: 1.1rem;
            padding: 8px 0;
            border-bottom: 1px dashed #ff333333;
        }

        .facts-simple-list p:last-child {
            border-bottom: none;
        }

        .facts-simple-list strong {
            color: white;
            margin-right: 8px;
        }

        .warning-section h2 {
            color: #ff3333;
        }

        .warning-section i {
            color: #ff3333;
        }

        .big-text {
            font-size: 1.2rem;
            color: #ff3333;
            margin: 15px 0 5px;
        }

        .mt-4 {
            margin-top: 25px;
        }
    </style>

    <script>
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