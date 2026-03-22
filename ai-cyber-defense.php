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
    <title>AI in Cyber Defense - CyberGuard</title>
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
                <span class="detail-badge research">🤖 RESEARCH</span>
                <h1 class="detail-title">AI in Cyber Defense</h1>
                <div class="detail-meta">
                    <span><i class="far fa-clock"></i> 3 days ago</span>
                    <span><i class="fas fa-fire"></i> 4.2k reads</span>
                </div>
            </div>
            
            <div class="detail-content">
                <!-- Simple Explanation Section for Non-Technical Users (PURPLE BOX REMOVED) -->
                <div class="detail-section simple-explanation">
                    <h2><i class="fas fa-lightbulb"></i> In Simple Words</h2>
                    <div class="simple-content">
                        <p class="big-text">🤖 <strong>What is AI in Cybersecurity?</strong></p>
                        <p>Imagine having a super-smart security guard who never sleeps, watches millions of cameras at once, and can spot a thief from a mile away. That's what AI does for computer security!</p>
                        
                        <p class="big-text mt-4">⚡ <strong>The Big Discovery</strong></p>
                        <p>Scientists have taught AI to find hackers 94% faster than humans can. It's like having a security system that can spot a suspicious person in a crowd of millions in just seconds!</p>
                        
                        <div class="simple-analogy">
                            <i class="fas fa-robot"></i>
                            <div>
                                <strong>Think of it like this:</strong> Traditional security is like a guard checking IDs at the door. AI is like having cameras that can spot suspicious behavior anywhere, predict where thieves might strike, and stop them before they even try!
                            </div>
                        </div>
                    </div>
                </div>

                <!-- How AI Protects You (Visual) -->
                <div class="detail-section">
                    <h2><i class="fas fa-shield-alt"></i> How AI Protects You</h2>
                    
                    <div class="protection-showcase">
                        <div class="protection-card">
                            <div class="protection-icon">👁️</div>
                            <h3>24/7 Monitoring</h3>
                            <p>AI watches everything happening on networks, all day and night, without getting tired</p>
                        </div>
                        
                        <div class="protection-card">
                            <div class="protection-icon">🎯</div>
                            <h3>Finds Hidden Threats</h3>
                            <p>Spots hackers trying to hide in normal internet traffic - like finding a needle in 1000 haystacks</p>
                        </div>
                        
                        <div class="protection-card">
                            <div class="protection-icon">⚡</div>
                            <h3>Instant Response</h3>
                            <p>Stops attacks in milliseconds - faster than any human could react</p>
                        </div>
                        
                        <div class="protection-card">
                            <div class="protection-icon">🔮</div>
                            <h3>Predicts Attacks</h3>
                            <p>Learns from past attacks to predict and prevent future ones</p>
                        </div>
                    </div>
                </div>

                <!-- The Amazing Stats (Made Simple) -->
                <div class="detail-section stats-section">
                    <h2><i class="fas fa-chart-line"></i> The Amazing Results</h2>
                    
                    <div class="stats-showcase">
                        <div class="stat-bubble">
                            <div class="bubble-number">94%</div>
                            <div class="bubble-label">FASTER</div>
                            <p>Finds threats almost twice as fast as traditional methods</p>
                        </div>
                        
                        <div class="stat-bubble">
                            <div class="bubble-number">67%</div>
                            <div class="bubble-label">LESS FALSE ALARMS</div>
                            <p>Fewer wrong alerts means less time wasted on fake threats</p>
                        </div>
                        
                        <div class="stat-bubble">
                            <div class="bubble-number">24/7</div>
                            <div class="bubble-label">ALWAYS WORKING</div>
                            <p>Never sleeps, never takes breaks, always protecting</p>
                        </div>
                    </div>
                    
                    <div class="stats-explanation">
                        <p><i class="fas fa-check-circle" style="color:#aa00ff;"></i> <strong>What this means for you:</strong> When you shop online, use banking apps, or send emails, AI is working behind the scenes to keep hackers away. It's like having an invisible bodyguard protecting your data!</p>
                    </div>
                </div>

                <!-- Real-World Examples -->
                <div class="detail-section real-world">
                    <h2><i class="fas fa-globe"></i> AI in Action: Real Examples</h2>
                    
                    <div class="examples-grid">
                        <div class="example-card">
                            <div class="example-icon">🏦</div>
                            <h3>Your Bank</h3>
                            <p>AI watches your transactions. If someone tries to use your card in another country while you're at home, AI blocks it and alerts you immediately.</p>
                        </div>
                        
                        <div class="example-card">
                            <div class="example-icon">📧</div>
                            <h3>Your Email</h3>
                            <p>Gmail and Outlook use AI to catch 99.9% of spam and phishing emails before they reach your inbox.</p>
                        </div>
                        
                        <div class="example-card">
                            <div class="example-icon">🏢</div>
                            <h3>Your Workplace</h3>
                            <p>AI protects company networks from hackers trying to steal employee data or customer information.</p>
                        </div>
                        
                        <div class="example-card">
                            <div class="example-icon">🛒</div>
                            <h3>Shopping Apps</h3>
                            <p>Amazon, Flipkart use AI to detect fake reviews and protect your payment information.</p>
                        </div>
                    </div>
                </div>

                <!-- AI vs Traditional: Simple Comparison -->
                <div class="detail-section comparison">
                    <h2><i class="fas fa-scale-balanced"></i> AI vs Traditional Security</h2>
                    
                    <div class="comparison-table">
                        <div class="comparison-row header">
                            <div class="comp-item">What it does</div>
                            <div class="comp-item">Old Way (Human)</div>
                            <div class="comp-item">New Way (AI)</div>
                        </div>
                        
                        <div class="comparison-row">
                            <div class="comp-item">Finding threats</div>
                            <div class="comp-item old">⏰ Takes hours</div>
                            <div class="comp-item new">⚡ Takes milliseconds</div>
                        </div>
                        
                        <div class="comparison-row">
                            <div class="comp-item">Working hours</div>
                            <div class="comp-item old">😴 Needs sleep</div>
                            <div class="comp-item new">🤖 Works 24/7</div>
                        </div>
                        
                        <div class="comparison-row">
                            <div class="comp-item">Mistakes</div>
                            <div class="comp-item old">❌ Many false alarms</div>
                            <div class="comp-item new">✅ Very few mistakes</div>
                        </div>
                        
                        <div class="comparison-row">
                            <div class="comp-item">Learning</div>
                            <div class="comp-item old">📚 Needs training</div>
                            <div class="comp-item new">🧠 Learns by itself</div>
                        </div>
                        
                        <div class="comparison-row">
                            <div class="comp-item">Speed</div>
                            <div class="comp-item old">🐢 Checks one thing at a time</div>
                            <div class="comp-item new">🚀 Checks millions at once</div>
                        </div>
                    </div>
                </div>

                <!-- How AI Predicts Attacks (Simple Explanation) -->
                <div class="detail-section prediction">
                    <h2><i class="fas fa-magic"></i> How AI Predicts Future Attacks</h2>
                    
                    <div class="prediction-steps">
                        <div class="pred-step">
                            <span class="step-num">1</span>
                            <div class="step-content">
                                <h3>Learns from Past</h3>
                                <p>AI studies millions of past cyberattacks - like a detective learning how criminals operate</p>
                            </div>
                        </div>
                        
                        <div class="pred-step">
                            <span class="step-num">2</span>
                            <div class="step-content">
                                <h3>Spots Patterns</h3>
                                <p>Notices small signs that humans would miss - like seeing a thief's footsteps before they enter</p>
                            </div>
                        </div>
                        
                        <div class="pred-step">
                            <span class="step-num">3</span>
                            <div class="step-content">
                                <h3>Predicts Danger</h3>
                                <p>Says "Warning! An attack might happen here" - like weather forecast but for cyber threats</p>
                            </div>
                        </div>
                        
                        <div class="pred-step">
                            <span class="step-num">4</span>
                            <div class="step-content">
                                <h3>Stops It Early</h3>
                                <p>Blocks the attack before it even starts - like stopping a thief before they pick the lock</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- What This Means for Normal People -->
                <div class="detail-section normal-impact">
                    <h2><i class="fas fa-users"></i> How This Helps You Every Day</h2>
                    
                    <div class="impact-list">
                        <div class="impact-item">
                            <span class="impact-emoji">🔒</span>
                            <div>
                                <strong>Safer Online Shopping</strong>
                                <p>Your credit card details are better protected when you buy things online</p>
                            </div>
                        </div>
                        
                        <div class="impact-item">
                            <span class="impact-emoji">📱</span>
                            <div>
                                <strong>Fewer Hack Attacks</strong>
                                <p>Less chance of someone stealing your Instagram, email, or banking passwords</p>
                            </div>
                        </div>
                        
                        <div class="impact-item">
                            <span class="impact-emoji">📧</span>
                            <div>
                                <strong>Less Spam & Scams</strong>
                                <p>AI catches fake emails trying to trick you into giving away passwords</p>
                            </div>
                        </div>
                        
                        <div class="impact-item">
                            <span class="impact-emoji">🏦</span>
                            <div>
                                <strong>Secure Banking</strong>
                                <p>Your money is safer when you use net banking or UPI apps</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fun Facts Section (SIMPLIFIED LIKE OTHER PAGES) -->
                <div class="detail-section fun-facts">
                    <h2><i class="fas fa-star"></i> Fun Facts About AI Security</h2>
                    <div class="facts-simple-list">
                        <p><strong>📊 Millions of Events</strong> - AI checks 1 million security events per second - like reading all books in a library in 1 second!</p>
                        <p><strong>🧠 Never Forgets</strong> - Remembers every attack ever seen - like having perfect memory of all criminals</p>
                        <p><strong>🌍 Works Globally</strong> - Protects against hackers from any country, any language, any time</p>
                        <p><strong>⚡ Super Fast</strong> - 94% faster than humans - like comparing a cheetah to a snail!</p>
                    </div>
                </div>

                <!-- Simple Analogy Video Game Version -->
                <div class="detail-section game-analogy">
                    <div class="game-box">
                        <i class="fas fa-gamepad"></i>
                        <h3>Video Game Analogy 🎮</h3>
                        <p>Think of traditional security like playing a game where you manually check every player for cheats. AI is like having an auto-anti-cheat that instantly detects and kicks out hackers, so you can enjoy the game peacefully!</p>
                    </div>
                </div>

                <!-- Technical Details (Optional) -->
                <div class="detail-section tech-details">
                    <details>
                        <summary><i class="fas fa-code"></i> Technical Details (For Tech Lovers) ⚙️</summary>
                        <div class="tech-content">
                            <p>🔬 <strong>How AI Detects Threats:</strong></p>
                            <ul>
                                <li><strong>Machine Learning Models:</strong> Uses neural networks trained on millions of malware samples to detect new variants</li>
                                <li><strong>Behavioral Analysis:</strong> Monitors user behavior patterns to spot anomalies (like unusual login times or data access)</li>
                                <li><strong>Zero-Day Detection:</strong> Identifies previously unknown attacks by analyzing code behavior, not just signatures</li>
                                <li><strong>False Positive Reduction:</strong> Advanced algorithms reduce alert fatigue by 67% through context-aware filtering</li>
                            </ul>
                            <p class="mt-3">⚡ <strong>94% faster detection</strong> means average response time dropped from 6 hours to just 20 minutes!</p>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Additional styles for this page */
        .detail-badge.research {
            background: linear-gradient(45deg, #aa00ff, #ff00aa);
            color: white;
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        /* Simple content without purple box */
        .simple-content {
            background: transparent;
            padding: 0;
            margin: 20px 0;
        }

        .simple-analogy {
            background: linear-gradient(135deg, #aa00ff11, #ff00aa11);
            border-left: 4px solid #aa00ff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .simple-analogy i {
            color: #aa00ff;
            font-size: 1.5rem;
        }

        .big-text {
            font-size: 1.2rem;
            color: #aa00ff;
            margin: 15px 0 5px;
        }

        .mt-4 {
            margin-top: 25px;
        }

        .protection-showcase {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .protection-card {
            background: rgba(170, 0, 255, 0.05);
            padding: 25px 20px;
            border-radius: 20px;
            text-align: center;
            border: 1px solid #aa00ff;
            transition: transform 0.3s;
        }

        .protection-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 30px #aa00ff33;
        }

        .protection-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }

        .protection-card h3 {
            color: #aa00ff;
            margin-bottom: 10px;
        }

        .protection-card p {
            color: #ccc;
            font-size: 0.95rem;
        }

        .stats-section {
            background: linear-gradient(135deg, #aa00ff11, #ff00aa11);
            border-radius: 30px;
            padding: 30px;
        }

        .stats-showcase {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 30px;
            margin: 30px 0;
        }

        .stat-bubble {
            text-align: center;
            padding: 25px;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            width: 180px;
            height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border: 3px solid #aa00ff;
        }

        .bubble-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #aa00ff;
        }

        .bubble-label {
            font-size: 0.9rem;
            color: white;
            margin: 5px 0;
        }

        .stat-bubble p {
            font-size: 0.8rem;
            color: #ccc;
        }

        .stats-explanation {
            background: rgba(170, 0, 255, 0.1);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
        }

        .examples-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .example-card {
            background: rgba(255, 255, 255, 0.02);
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            border: 1px solid #aa00ff;
        }

        .example-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .example-card h3 {
            color: #aa00ff;
            margin-bottom: 10px;
        }

        .example-card p {
            color: #ccc;
        }

        .comparison-table {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 20px;
            overflow: hidden;
            margin-top: 20px;
        }

        .comparison-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            border-bottom: 1px solid #aa00ff33;
        }

        .comparison-row.header {
            background: #aa00ff33;
            font-weight: bold;
            color: white;
        }

        .comp-item {
            padding: 15px;
            text-align: center;
        }

        .comp-item.old {
            color: #ff6666;
        }

        .comp-item.new {
            color: #00ff99;
        }

        .prediction-steps {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .pred-step {
            display: flex;
            align-items: center;
            gap: 20px;
            background: rgba(170, 0, 255, 0.05);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #aa00ff;
        }

        .step-num {
            background: #aa00ff;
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
            color: #aa00ff;
            margin-bottom: 5px;
        }

        .step-content p {
            color: #ccc;
        }

        .impact-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .impact-item {
            display: flex;
            align-items: center;
            gap: 20px;
            background: rgba(170, 0, 255, 0.05);
            padding: 15px 20px;
            border-radius: 12px;
        }

        .impact-emoji {
            font-size: 2rem;
            min-width: 50px;
            text-align: center;
        }

        .impact-item strong {
            color: #aa00ff;
            display: block;
            margin-bottom: 5px;
        }

        .impact-item p {
            color: #ccc;
        }

        /* Simple list style for Fun Facts (like other pages) */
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
            border-bottom: 1px dashed #aa00ff33;
        }

        .facts-simple-list p:last-child {
            border-bottom: none;
        }

        .facts-simple-list strong {
            color: #aa00ff;
            margin-right: 8px;
        }

        .game-analogy {
            margin-top: 30px;
        }

        .game-box {
            background: linear-gradient(135deg, #aa00ff22, #ff00aa22);
            border: 2px solid #aa00ff;
            border-radius: 30px;
            padding: 30px;
            text-align: center;
        }

        .game-box i {
            font-size: 3rem;
            color: #aa00ff;
            margin-bottom: 15px;
        }

        .game-box h3 {
            color: #aa00ff;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .game-box p {
            color: white;
            font-size: 1.2rem;
            line-height: 1.6;
        }

        .tech-details {
            margin-top: 30px;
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