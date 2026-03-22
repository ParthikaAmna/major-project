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
    <title>Quantum Encryption Breakthrough - CyberGuard</title>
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
                <span class="detail-badge">TRENDING</span>
                <h1 class="detail-title">Quantum Encryption Breakthrough</h1>
                <div class="detail-meta">
                    <span><i class="far fa-clock"></i> 4 hours ago</span>
                    <span><i class="fas fa-fire"></i> 2.4k reads</span>
                </div>
            </div>
            
            <div class="detail-content">
                <!-- Simple Explanation Section for Non-Technical Users -->
                <div class="detail-section simple-explanation">
                    <h2><i class="fas fa-lightbulb"></i> In Simple Words</h2>
                    <div class="simple-box">
                        <p class="big-text">🔐 <strong>What is Quantum Encryption?</strong></p>
                        <p>Imagine you have a secret diary. Right now, you lock it with a normal lock. But what if someone invents a magic key that can open ANY normal lock in seconds? That's what quantum computers might do to our current passwords and encryption.</p>
                        
                        <p class="big-text mt-4">💡 <strong>The Breakthrough</strong></p>
                        <p>Scientists have created a NEW type of lock that even magic keys (quantum computers) cannot break easily. It's like inventing a lock that changes its shape every time someone tries to pick it!</p>
                        
                        <div class="simple-analogy">
                            <i class="fas fa-crown"></i>
                            <div>
                                <strong>Think of it like this:</strong> Current encryption is like a 100-digit password. Quantum computers can guess it in minutes. The new encryption is like a password that changes every millisecond - impossible to guess!
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Why This Matters -->
                <div class="detail-section">
                    <h2><i class="fas fa-question-circle"></i> Why Should You Care?</h2>
                    <div class="why-matter-grid">
                        <div class="matter-item">
                            <i class="fas fa-lock"></i>
                            <h3>Your Bank Account</h3>
                            <p>Protects your money and online transactions from future quantum attacks</p>
                        </div>
                        <div class="matter-item">
                            <i class="fas fa-envelope"></i>
                            <h3>Private Messages</h3>
                            <p>Keeps your WhatsApp, emails, and photos safe forever</p>
                        </div>
                        <div class="matter-item">
                            <i class="fas fa-id-card"></i>
                            <h3>Personal Data</h3>
                            <p>Secures your passwords, medical records, and identity documents</p>
                        </div>
                    </div>
                </div>

                <!-- What This Means for Normal People -->
                <div class="detail-section">
                    <h2><i class="fas fa-users"></i> What This Means for You</h2>
                    <div class="normal-people-list">
                        <div class="normal-item">
                            <span class="emoji">🛡️</span>
                            <p><strong>Your data stays safe</strong> - Even when super-powerful computers arrive, your secrets remain secret</p>
                        </div>
                        <div class="normal-item">
                            <span class="emoji">📱</span>
                            <p><strong>No change for you</strong> - You won't notice anything different. Your phone and apps will just keep working, but safer</p>
                        </div>
                        <div class="normal-item">
                            <span class="emoji">🌐</span>
                            <p><strong>Future-proof</strong> - Everything you do online (shopping, banking, chatting) will be protected for decades</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Facts in Easy Language -->
                <div class="detail-section fun-facts">
                    <h2><i class="fas fa-star"></i> Quick & Easy Facts</h2>
                    <div class="facts-grid">
                        <div class="fact-card">
                            <div class="fact-icon">⚡</div>
                            <h3>Super Fast</h3>
                            <p>100x quicker than old methods - like comparing a rocket to a bicycle!</p>
                        </div>
                        <div class="fact-card">
                            <div class="fact-icon">🛡️</div>
                            <h3>Unbreakable</h3>
                            <p>Even future supercomputers can't crack it - like trying to count all stars in the universe!</p>
                        </div>
                        <div class="fact-card">
                            <div class="fact-icon">🏆</div>
                            <h3>Global Standard</h3>
                            <p>World's top security experts are approving it - like getting 5-star rating from all chefs!</p>
                        </div>
                    </div>
                </div>

                <!-- Technical Details (Optional - for curious users) -->
                <div class="detail-section tech-details">
                    <details>
                        <summary><i class="fas fa-robot"></i> Technical Details (For Tech Lovers) ⚙️</summary>
                        <div class="tech-content">
                            <p>🔬 The breakthrough uses <strong>lattice-based cryptography</strong> - imagine a 3D grid with millions of points. Finding the right path is easy for your computer but nearly impossible for quantum computers.</p>
                            <ul>
                                <li>Resists both classical and quantum computing attacks</li>
                                <li>Based on mathematical problems that even quantum computers find extremely hard to solve</li>
                                <li>Currently being evaluated by NIST for worldwide adoption</li>
                            </ul>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Additional styles for simple explanations */
        .simple-box {
            background: rgba(0, 255, 255, 0.05);
            border: 1px solid #00ffff33;
            border-radius: 20px;
            padding: 25px;
            margin: 20px 0;
        }

        .big-text {
            font-size: 1.2rem;
            color: #00ffff;
            margin: 15px 0 5px;
        }

        .mt-4 {
            margin-top: 25px;
        }

        .simple-analogy {
            background: linear-gradient(135deg, #00ffff11, #0000ff11);
            border-left: 4px solid #00ffff;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .simple-analogy i {
            font-size: 2rem;
            color: #00ffff;
        }

        .why-matter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .matter-item {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #00ffff22;
            transition: transform 0.3s;
        }

        .matter-item:hover {
            transform: translateY(-5px);
            border-color: #00ffff;
        }

        .matter-item i {
            font-size: 2.5rem;
            color: #00ffff;
            margin-bottom: 10px;
        }

        .matter-item h3 {
            color: white;
            margin-bottom: 10px;
        }

        .matter-item p {
            color: #ccc;
            font-size: 0.95rem;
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
            border: 1px solid #00ffff22;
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

        .facts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .fact-card {
            background: linear-gradient(145deg, #00ffff08, #0000ff08);
            border: 1px solid #00ffff33;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
        }

        .fact-card:hover {
            border-color: #00ffff;
            box-shadow: 0 0 20px #00ffff33;
        }

        .fact-icon {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .fact-card h3 {
            color: #00ffff;
            margin-bottom: 10px;
        }

        .fact-card p {
            color: #bbb;
            font-size: 0.95rem;
        }

        .tech-details {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px dashed #00ffff33;
        }

        details {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            padding: 15px;
        }

        summary {
            color: #00ffff;
            cursor: pointer;
            font-weight: 500;
            list-style: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        summary:hover {
            opacity: 0.9;
        }

        .tech-content {
            margin-top: 15px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 8px;
            color: #ccc;
        }

        .tech-content ul {
            margin-top: 10px;
            padding-left: 20px;
        }

        .tech-content li {
            margin: 5px 0;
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
