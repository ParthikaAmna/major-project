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
    <title>Mobile Security 2025 - CyberGuard</title>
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
                    <div class="user-dropdown"><div class="user-avatar" onclick="toggleDropdown()"><?php echo $userInitial; ?></div><div id="userDropdown" class="dropdown-content"><div class="dropdown-header"><div class="user-name"><?php echo htmlspecialchars($userName); ?></div><div class="user-email"><?php echo htmlspecialchars($_SESSION['user_email']); ?></div></div><?php if ($isAdmin): ?><a href="admin_dashboard.php"><i class="fas fa-user-shield"></i> Admin Panel</a><?php endif; ?><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></div></div>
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
                <span class="detail-badge guide">📱 GUIDE</span>
                <h1 class="detail-title">Mobile Security 2024</h1>
                <div class="detail-meta">
                    <span><i class="far fa-clock"></i> 2 days ago</span>
                    <span><i class="fas fa-fire"></i> 3.1k reads</span>
                </div>
            </div>
            
            <div class="detail-content">
                <!-- Simple Explanation Section for Non-Technical Users -->
                <div class="detail-section simple-explanation">
                    <h2><i class="fas fa-lightbulb"></i> In Simple Words</h2>
                    <div class="simple-box guide-box">
                        <p class="big-text">📱 <strong>Why Mobile Security Matters?</strong></p>
                        <p>Your smartphone is like a mini-computer that knows everything about you - where you live, who you talk to, what you buy, your passwords, and even your credit card details. Protecting it is like locking your house door!</p>
                        
                        <p class="big-text mt-4">🔍 <strong>What Are the Dangers?</strong></p>
                        <p>Hackers can spy on you through apps, steal your photos, track your location, or even record your calls without you knowing. It's like someone secretly watching you through your phone's camera!</p>
                        
                        <div class="simple-analogy guide-analogy">
                            <i class="fas fa-shield-alt"></i>
                            <div>
                                <strong>Think of it like this:</strong> Just as you lock your car and don't leave valuables visible, you need to "lock" your phone and control what apps can see. This guide helps you do exactly that!
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Common Mobile Threats (Visual) -->
                <div class="detail-section">
                    <h2><i class="fas fa-skull-crosswalk"></i> Common Mobile Dangers</h2>
                    <div class="threats-grid">
                        <div class="threat-item">
                            <div class="threat-icon">🕵️</div>
                            <h3>Spyware</h3>
                            <p>Apps that secretly watch you - track your location, read messages, see photos</p>
                        </div>
                        <div class="threat-item">
                            <div class="threat-icon">📧</div>
                            <h3>Fake Apps</h3>
                            <p>Fake banking or shopping apps that steal your passwords and money</p>
                        </div>
                        <div class="threat-item">
                            <div class="threat-icon">📡</div>
                            <h3>Public WiFi Theft</h3>
                            <p>Hackers steal your data when you use free WiFi at coffee shops</p>
                        </div>
                        <div class="threat-item">
                            <div class="threat-icon">🔓</div>
                            <h3>Phone Theft</h3>
                            <p>If someone steals your phone, they can access your bank, email, photos</p>
                        </div>
                    </div>
                </div>

                <!-- Complete Protection Guide (Simple, Step-by-Step) -->
                <div class="detail-section protection-guide">
                    <h2><i class="fas fa-check-circle"></i> Complete Protection Guide</h2>
                    <p class="highlight-text guide-highlight">Complete guide to securing smartphones against the latest spyware and tracking threats.</p>
                    
                    <div class="os-tabs">
                        <div class="os-tab active" onclick="showOSTab('ios')">📱 iPhone (iOS)</div>
                        <div class="os-tab" onclick="showOSTab('android')">🤖 Android</div>
                        <div class="os-tab" onclick="showOSTab('general')">🛡️ All Phones</div>
                    </div>

                    <!-- iOS Security (Simple) -->
                    <div id="ios" class="os-content active">
                        <div class="os-header">
                            <i class="fab fa-apple"></i>
                            <h3>iPhone Security Made Simple</h3>
                        </div>
                        
                        <div class="security-steps">
                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Lock Down Your iPhone</h4>
                                    <p>Enable "Lockdown Mode" - it's like putting your phone in a super-secure safe. Great for journalists, activists, or anyone worried about hacking.</p>
                                    <span class="how-to">Settings > Privacy & Security > Lockdown Mode</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Turn Off iMessage When Not Needed</h4>
                                    <p>Hackers can sometimes send spyware through messages. If you're not using iMessage, turn it off.</p>
                                    <span class="how-to">Settings > Messages > iMessage (toggle off)</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Use Physical Security Key</h4>
                                    <p>For your Apple ID, use a physical key (like a USB stick) instead of just a password. Hackers can't steal what they don't have!</p>
                                    <span class="how-to">Settings > Your Name > Password & Security > Security Keys</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Stop Apps From Tracking You</h4>
                                    <p>Ask apps not to track you across other apps and websites.</p>
                                    <span class="how-to">Settings > Privacy & Security > Tracking > Turn off</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Android Security (Simple) -->
                    <div id="android" class="os-content">
                        <div class="os-header">
                            <i class="fab fa-android"></i>
                            <h3>Android Security Made Simple</h3>
                        </div>
                        
                        <div class="security-steps">
                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Turn On Play Protect</h4>
                                    <p>It's Google's bodyguard for your phone - automatically checks apps for viruses.</p>
                                    <span class="how-to">Google Play Store > Profile > Play Protect > Turn on</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Use Work Profile for Sensitive Apps</h4>
                                    <p>Create a separate, secure space on your phone for banking and important apps.</p>
                                    <span class="how-to">Settings > Accounts > Work profile > Set up</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Only Download From Play Store</h4>
                                    <p>Never install apps from websites or messages - they might be fake and steal your data.</p>
                                    <span class="how-to">Settings > Security > "Install unknown apps" > Turn off</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Check App Permissions</h4>
                                    <p>See what apps can access. A flashlight app doesn't need your contacts!</p>
                                    <span class="how-to">Settings > Privacy > Permission manager</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- General Protection (For All Phones) -->
                    <div id="general" class="os-content">
                        <div class="os-header">
                            <i class="fas fa-shield-alt"></i>
                            <h3>Protection for All Phones</h3>
                        </div>
                        
                        <div class="security-steps">
                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Keep Everything Updated</h4>
                                    <p>Updates fix security holes. Think of them as vaccines for your phone!</p>
                                    <span class="how-to">Settings > Software Update > Download & Install</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Use VPN on Public WiFi</h4>
                                    <p>At coffee shops, airports, hotels - VPN encrypts your data so hackers can't steal it.</p>
                                    <span class="how-to">Download a trusted VPN app (like ProtonVPN, TunnelBear)</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Use Strong Passwords</h4>
                                    <p>Not "123456"! Use different passwords for each account. Use a password manager if needed.</p>
                                    <span class="how-to">Try: A sentence like "MyCatLovesFish2024!" is strong and easy to remember</span>
                                </div>
                            </div>

                            <div class="security-step">
                                <div class="step-check">✅</div>
                                <div class="step-info">
                                    <h4>Two-Factor Authentication (2FA)</h4>
                                    <p>Even if someone gets your password, they need a code from your phone to login.</p>
                                    <span class="how-to">Settings > Password & Security > Two-Factor Authentication</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Security Checklist -->
                <div class="detail-section checklist-section">
                    <h2><i class="fas fa-clipboard-check"></i> Quick Security Checklist</h2>
                    <p class="checklist-intro">Copy this checklist and check off items as you complete them:</p>
                    
                    <div class="checklist">
                        <label class="checklist-item">
                            <input type="checkbox"> <span>Screen lock enabled (PIN, pattern, or fingerprint)</span>
                        </label>
                        <label class="checklist-item">
                            <input type="checkbox"> <span>Automatic updates turned on</span>
                        </label>
                        <label class="checklist-item">
                            <input type="checkbox"> <span>No suspicious apps installed</span>
                        </label>
                        <label class="checklist-item">
                            <input type="checkbox"> <span>App permissions reviewed (camera, microphone, location)</span>
                        </label>
                        <label class="checklist-item">
                            <input type="checkbox"> <span>Find My Phone feature enabled</span>
                        </label>
                        <label class="checklist-item">
                            <input type="checkbox"> <span>Two-factor authentication on important accounts</span>
                        </label>
                        <label class="checklist-item">
                            <input type="checkbox"> <span>Backup turned on (Google Drive/iCloud)</span>
                        </label>
                    </div>
                </div>

                <!-- Spyware Warning Signs -->
                <div class="detail-section warning-signs">
                    <h2><i class="fas fa-exclamation-triangle"></i> Signs Your Phone Might Be Hacked</h2>
                    
                    <div class="signs-grid">
                        <div class="sign-item">
                            <span class="sign-icon">🔋</span>
                            <h3>Battery Drains Fast</h3>
                            <p>Spyware runs in background, using up battery</p>
                        </div>
                        <div class="sign-item">
                            <span class="sign-icon">🌡️</span>
                            <h3>Phone Gets Hot</h3>
                            <p>Hidden apps make your phone work harder</p>
                        </div>
                        <div class="sign-item">
                            <span class="sign-icon">📊</span>
                            <h3>High Data Usage</h3>
                            <p>Spyware sends your data to hackers</p>
                        </div>
                        <div class="sign-item">
                            <span class="sign-icon">🔄</span>
                            <h3>Random Restarts</h3>
                            <p>Phone acts strange or crashes often</p>
                        </div>
                    </div>
                    
                    <div class="what-to-do">
                        <p><strong>If you see these signs:</strong> Run a security scan, remove suspicious apps, or reset your phone to factory settings.</p>
                    </div>
                </div>

                <!-- Simple Daily Habits -->
                <div class="detail-section habits">
                    <h2><i class="fas fa-clock"></i> 5 Simple Daily Habits</h2>
                    
                    <div class="habits-list">
                        <div class="habit">
                            <span class="habit-number">1</span>
                            <p><strong>Morning:</strong> Check for app updates</p>
                        </div>
                        <div class="habit">
                            <span class="habit-number">2</span>
                            <p><strong>Throughout day:</strong> Don't click suspicious links in messages</p>
                        </div>
                        <div class="habit">
                            <span class="habit-number">3</span>
                            <p><strong>When installing apps:</strong> Check permissions - why does a game need your contacts?</p>
                        </div>
                        <div class="habit">
                            <span class="habit-number">4</span>
                            <p><strong>On public WiFi:</strong> Turn on VPN before checking email or banking</p>
                        </div>
                        <div class="habit">
                            <span class="habit-number">5</span>
                            <p><strong>Night:</strong> Lock your phone (don't leave it unlocked)</p>
                        </div>
                    </div>
                </div>

                <!-- Technical Details (Optional) -->
                <div class="detail-section tech-details">
                    <details>
                        <summary><i class="fas fa-microchip"></i> Technical Details (For Tech Lovers) ⚙️</summary>
                        <div class="tech-content">
                            <p>🔬 <strong>Advanced Security Measures:</strong></p>
                            <ul>
                                <li><strong>iOS Lockdown Mode:</strong> Disables message attachments, link previews, and complex web technologies to prevent zero-click exploits</li>
                                <li><strong>Android Verified Boot:</strong> Checks system integrity at startup to prevent tampering</li>
                                <li><strong>Hardware Security Keys:</strong> FIDO2 compliant keys provide phishing-resistant 2FA</li>
                                <li><strong>App Sandboxing:</strong> Each app runs in isolated environment to contain potential malware</li>
                            </ul>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Additional styles for mobile security page */
        .detail-badge.guide {
            background: linear-gradient(45deg, #00cc99, #0066ff);
            color: white;
        }

        .simple-box.guide-box {
            background: rgba(0, 255, 200, 0.05);
            border: 1px solid #00cc99;
        }

        .simple-analogy.guide-analogy {
            background: linear-gradient(135deg, #00cc9911, #0066ff11);
            border-left: 4px solid #00cc99;
        }

        .threats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .threat-item {
            background: rgba(255, 0, 0, 0.05);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #ff4444;
        }

        .threat-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .threat-item h3 {
            color: #ff4444;
            margin-bottom: 10px;
        }

        .threat-item p {
            color: #ccc;
            font-size: 0.95rem;
        }

        .guide-highlight {
            background: linear-gradient(45deg, #00cc99, #0066ff);
            color: white;
            padding: 20px;
            border-radius: 12px;
            font-size: 1.2rem;
            margin: 20px 0;
        }

        .os-tabs {
            display: flex;
            gap: 10px;
            margin: 30px 0 20px;
            flex-wrap: wrap;
        }

        .os-tab {
            padding: 12px 25px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid #00ffff33;
            border-radius: 30px;
            cursor: pointer;
            color: white;
            transition: all 0.3s;
        }

        .os-tab:hover {
            background: #00ffff11;
            border-color: #00ffff;
        }

        .os-tab.active {
            background: #00ffff22;
            border-color: #00ffff;
            color: #00ffff;
        }

        .os-content {
            display: none;
        }

        .os-content.active {
            display: block;
        }

        .os-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        .os-header i {
            font-size: 2rem;
            color: #00ffff;
        }

        .os-header h3 {
            color: white;
            font-size: 1.6rem;
        }

        .security-steps {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .security-step {
            display: flex;
            gap: 20px;
            background: rgba(0, 255, 255, 0.03);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #00ffff33;
        }

        .step-check {
            font-size: 1.8rem;
            min-width: 50px;
        }

        .step-info h4 {
            color: #00ffff;
            margin-bottom: 8px;
            font-size: 1.2rem;
        }

        .step-info p {
            color: #ddd;
            margin-bottom: 8px;
        }

        .how-to {
            display: inline-block;
            background: rgba(0, 0, 0, 0.5);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            color: #00ffff;
            border: 1px solid #00ffff33;
        }

        .checklist-section {
            background: rgba(0, 255, 200, 0.05);
            border-radius: 20px;
            padding: 25px;
        }

        .checklist {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .checklist-item {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #ddd;
            cursor: pointer;
            padding: 10px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 10px;
        }

        .checklist-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: #00ffff;
        }

        .warning-signs {
            background: rgba(255, 68, 68, 0.05);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid #ff4444;
        }

        .signs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .sign-item {
            background: rgba(0, 0, 0, 0.3);
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #ff4444;
        }

        .sign-icon {
            font-size: 2rem;
            margin-bottom: 8px;
            display: block;
        }

        .sign-item h3 {
            color: #ff4444;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .sign-item p {
            color: #ccc;
            font-size: 0.9rem;
        }

        .what-to-do {
            background: rgba(255, 68, 68, 0.1);
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
        }

        .what-to-do p {
            color: white;
        }

        .habits {
            background: linear-gradient(135deg, #00ffff11, #0066ff11);
            border-radius: 20px;
            padding: 25px;
        }

        .habits-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }

        .habit {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
        }

        .habit-number {
            background: #00ffff;
            color: black;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }

        .habit p {
            color: #ddd;
        }

        .habit strong {
            color: #00ffff;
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

        // Simple tab switching
        function showOSTab(os) {
            // Hide all OS content
            document.querySelectorAll('.os-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.os-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected OS content
            document.getElementById(os).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
