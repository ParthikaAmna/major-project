<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
// Set admin initial as 'A', otherwise use first letter of username
$userInitial = $isAdmin ? 'A' : strtoupper(substr($userName, 0, 1));
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01//EN" "http://www.w3.org/TR/html4/strict.dtd">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberShield | Password Strength Checker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Password Checker Specific Styles */
        .password-checker-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .password-checker-main {
            flex: 1;
            padding: 40px 20px;
        }
        
        .password-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .password-header h1 {
            color: var(--cyber-blue);
            font-size: 2.5rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .password-header p {
            color: #a0aec0;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .checker-card {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(15, 20, 35, 0.95);
            border-radius: 20px;
            border: 1px solid rgba(0, 212, 255, 0.3);
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
        }
        
        .checker-header {
            padding: 40px;
            text-align: center;
            background: linear-gradient(90deg, rgba(0, 212, 255, 0.1), rgba(123, 44, 191, 0.1));
            border-bottom: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        .checker-header h2 {
            color: var(--cyber-blue);
            font-size: 1.8rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .checker-header p {
            color: #a0aec0;
        }
        
        .checker-content {
            padding: 40px;
        }
        
        /* Password Input Section */
        .password-input-section {
            margin-bottom: 40px;
        }
        
        .input-group {
            margin-bottom: 25px;
        }
        
        .input-label {
            display: block;
            margin-bottom: 10px;
            color: #a0aec0;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .input-with-icon {
            position: relative;
            z-index: 1;
        }
        
        .password-input {
            width: 100%;
            padding: 18px 60px 18px 50px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: white;
            font-size: 1.1rem;
            font-family: monospace;
            transition: all 0.3s ease;
        }
        
        .password-input:focus {
            outline: none;
            border-color: var(--cyber-blue);
            box-shadow: 0 0 25px rgba(0, 212, 255, 0.3);
            background: rgba(255, 255, 255, 0.08);
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cyber-blue);
            font-size: 1.2rem;
        }
        
        .password-toggle {
           position: absolute;
           right: 15px;
           top: 50%;
           transform: translateY(-50%);
           background: none;
           border: none;
           color: #a0aec0;
           cursor: pointer;
           font-size: 1.1rem;
           padding: 5px;
           transition: color 0.3s ease;
           z-index: 10;
        }

        .password-toggle:hover {
            color: var(--cyber-blue);
        }
          
        /* Strength Meter */
        .strength-meter-container {
            margin: 30px 0;
        }
        
        .strength-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .strength-header h3 {
            color: #a0aec0;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .strength-score {
            font-size: 2rem;
            font-weight: 900;
            color: var(--cyber-red);
        }
        
        .strength-meter {
            height: 12px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 10px;
            position: relative;
        }
        
        .strength-fill {
            height: 100%;
            width: 0%;
            border-radius: 6px;
            transition: all 0.5s ease;
            background: var(--cyber-red);
        }
        
        .strength-label {
            font-size: 1.2rem;
            font-weight: 700;
            text-align: center;
            margin-top: 10px;
            color: var(--cyber-red);
        }
        
        /* Requirements */
        .requirements-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .requirements-section h3 {
            color: #a0aec0;
            font-size: 1.2rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .requirements-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .requirement-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #a0aec0;
            font-size: 0.95rem;
        }
        
        .requirement-item i {
            font-size: 0.9rem;
            color: var(--cyber-red);
        }
        
        .requirement-item.valid i {
            color: var(--cyber-green);
        }
        
        /* Suggestions */
        .suggestions-section {
            background: rgba(0, 212, 255, 0.05);
            border: 1px solid rgba(0, 212, 255, 0.2);
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .suggestions-section h3 {
            color: var(--cyber-blue);
            font-size: 1.2rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .suggestions-list {
            display: grid;
            gap: 10px;
        }
        
        .suggestion-item {
            color: #a0aec0;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 6px;
            border-left: 3px solid var(--cyber-orange);
        }
        
        .suggestion-item strong {
            color: white;
            margin-right: 5px;
        }
        
        /* Password Generator */
        .generator-section {
            background: rgba(123, 44, 191, 0.05);
            border: 1px solid rgba(123, 44, 191, 0.2);
            border-radius: 10px;
            padding: 25px;
        }
        
        .generator-section h3 {
            color: var(--cyber-purple);
            font-size: 1.2rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .generator-controls {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .length-slider {
            flex: 1;
            min-width: 200px;
        }
        
        .length-label {
            display: block;
            color: #a0aec0;
            margin-bottom: 10px;
        }
        
        .slider-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .slider {
            flex: 1;
            height: 6px;
            appearance: none;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            outline: none;
        }
        
        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            background: var(--cyber-purple);
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid white;
        }
        
        .length-value {
            color: white;
            font-weight: 600;
            min-width: 30px;
            text-align: center;
        }
        
        .checkbox-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #a0aec0;
            cursor: pointer;
        }
        
        .checkbox-label input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .generate-btn {
            background: linear-gradient(90deg, var(--cyber-purple), var(--cyber-blue));
            border: none;
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .generate-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(123, 44, 191, 0.4);
        }
        
        .generated-password {
            margin-top: 20px;
            padding: 20px;
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid var(--cyber-green);
            border-radius: 10px;
            font-family: monospace;
            font-size: 1.3rem;
            color: var(--cyber-green);
            word-break: break-all;
            display: none;
        }
        
        .copy-btn {
            display: inline-block;
            margin-top: 10px;
            background: rgba(0, 255, 136, 0.2);
            border: 1px solid var(--cyber-green);
            color: var(--cyber-green);
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .copy-btn:hover {
            background: var(--cyber-green);
            color: white;
        }
        
        /* Time to Crack */
        .crack-time-section {
            background: rgba(255, 46, 99, 0.05);
            border: 1px solid rgba(255, 46, 99, 0.2);
            border-radius: 10px;
            padding: 25px;
            margin-top: 30px;
            text-align: center;
        }
        
        .crack-time-section h3 {
            color: var(--cyber-red);
            font-size: 1.2rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .crack-time {
            font-size: 2.5rem;
            font-weight: 900;
            color: var(--cyber-red);
            margin: 15px 0;
        }
        
        .crack-description {
            color: #a0aec0;
            font-size: 1rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .password-header h1 {
                font-size: 2rem;
            }
            
            .checker-header {
                padding: 30px 20px;
            }
            
            .checker-content {
                padding: 30px 20px;
            }
            
            .analyze-btn {
                position: static;
                transform: none;
                margin-top: 10px;
                width: 100%;
            }
            
            .password-input {
                padding-right: 15px;
            }
            
            .requirements-list {
                grid-template-columns: 1fr;
            }
            
            .generator-controls {
                flex-direction: column;
            }
        }
        
        /* User Avatar Dropdown */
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
    </style>
</head>
<body class="password-checker-container">
    <!-- Navigation -->
    <div class="navbar">
        <div class="container">
            <div class="logo">
                <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                <div class="pulse-dot"></div>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link"><i class="fas fa-home"></i> <span>Home</span></a>
                <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
                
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
                        <?php if ($isAdmin): ?>
                            <a href="admin_dashboard.php"><i class="fas fa-user-shield"></i> Admin Panel</a>
                        <?php endif; ?>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="password-checker-main">
        <div class="password-header">
            <h1><i class="fas fa-lock"></i> PASSWORD STRENGTH ANALYZER</h1>
            <p>Enter your password to check its strength and get suggestions for improvement</p>
        </div>

        <div class="checker-card">
            <div class="checker-header">
                <h2><i class="fas fa-user-secret"></i> CHECK PASSWORD SECURITY</h2>
                <p>Real-time analysis and suggestions</p>
            </div>

            <div class="checker-content">
                <!-- Password Input Section -->
                <div class="password-input-section">
                    <div class="input-group">
                        <label class="input-label" for="passwordInput">
                            <i class="fas fa-key"></i> Enter Your Password
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   id="passwordInput" 
                                   class="password-input"
                                   placeholder="Type or paste your password here..."
                                   autocomplete="off">
                            <!-- Eye icon toggle button -->
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Strength Meter -->
                <div class="strength-meter-container">
                    <div class="strength-header">
                        <h3><i class="fas fa-chart-line"></i> PASSWORD STRENGTH</h3>
                        <div class="strength-score" id="strengthScore">0%</div>
                    </div>
                    
                    <div class="strength-meter">
                        <div class="strength-fill" id="strengthFill"></div>
                    </div>
                    
                    <div class="strength-label" id="strengthLabel">Enter a password to begin analysis</div>
                </div>

                <!-- Requirements Check -->
                <div class="requirements-section">
                    <h3><i class="fas fa-list-check"></i> SECURITY REQUIREMENTS</h3>
                    <div class="requirements-list" id="requirementsList">
                        <div class="requirement-item" id="reqLength">
                            <i class="fas fa-times"></i>
                            <span>At least 12 characters</span>
                        </div>
                        <div class="requirement-item" id="reqUppercase">
                            <i class="fas fa-times"></i>
                            <span>Contains uppercase letters (A-Z)</span>
                        </div>
                        <div class="requirement-item" id="reqLowercase">
                            <i class="fas fa-times"></i>
                            <span>Contains lowercase letters (a-z)</span>
                        </div>
                        <div class="requirement-item" id="reqNumbers">
                            <i class="fas fa-times"></i>
                            <span>Contains numbers (0-9)</span>
                        </div>
                        <div class="requirement-item" id="reqSpecial">
                            <i class="fas fa-times"></i>
                            <span>Contains special characters (!@#$%^&*)</span>
                        </div>
                        <div class="requirement-item" id="reqNoCommon">
                            <i class="fas fa-times"></i>
                            <span>Not a common password</span>
                        </div>
                    </div>
                </div>

                <!-- Suggestions -->
                <div class="suggestions-section" id="suggestionsSection" style="display: none;">
                    <h3><i class="fas fa-lightbulb"></i> SUGGESTIONS FOR IMPROVEMENT</h3>
                    <div class="suggestions-list" id="suggestionsList">
                        <!-- Suggestions will be added here -->
                    </div>
                </div>

                <!-- Password Generator -->
                <div class="generator-section">
                    <h3><i class="fas fa-magic"></i> GENERATE STRONG PASSWORD</h3>
                    
                    <div class="generator-controls">
                        <div class="length-slider">
                            <label class="length-label">Password Length: <span id="lengthValue">16</span> characters</label>
                            <div class="slider-container">
                                <input type="range" min="8" max="32" value="16" class="slider" id="lengthSlider">
                                <span class="length-value" id="lengthDisplay">16</span>
                            </div>
                        </div>
                        
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" id="includeUppercase" checked>
                                Uppercase (A-Z)
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="includeLowercase" checked>
                                Lowercase (a-z)
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="includeNumbers" checked>
                                Numbers (0-9)
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" id="includeSpecial" checked>
                                Special (!@#$)
                            </label>
                        </div>
                    </div>
                    
                    <button class="generate-btn" id="generateBtn">
                        <i class="fas fa-random"></i>
                        GENERATE SECURE PASSWORD
                    </button>
                    
                    <div class="generated-password" id="generatedPassword">
                        <div id="passwordOutput"></div>
                        <button class="copy-btn" id="copyBtn">
                            <i class="fas fa-copy"></i> Copy to Clipboard
                        </button>
                    </div>
                </div>

                <!-- Time to Crack -->
                <div class="crack-time-section" id="crackTimeSection" style="display: none;">
                    <h3><i class="fas fa-clock"></i> TIME TO CRACK ESTIMATION</h3>
                    <div class="crack-time" id="crackTime">Instantly</div>
                    <div class="crack-description" id="crackDescription">
                        Very weak password - can be cracked instantly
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
        // Common passwords list for checking
        const commonPasswords = [
            'password', '123456', '12345678', '123456789', '12345',
            'qwerty', 'abc123', 'password1', 'admin', 'letmein',
            'welcome', 'monkey', 'dragon', 'football', 'baseball',
            'master', 'hello', 'login', 'princess', 'sunshine',
            'trustno1', 'superman', 'iloveyou', 'starwars', 'batman'
        ];

        // DOM Elements
        const passwordInput = document.getElementById('passwordInput');
        const togglePassword = document.getElementById('togglePassword');
        const strengthScore = document.getElementById('strengthScore');
        const strengthFill = document.getElementById('strengthFill');
        const strengthLabel = document.getElementById('strengthLabel');
        const suggestionsSection = document.getElementById('suggestionsSection');
        const suggestionsList = document.getElementById('suggestionsList');
        const crackTimeSection = document.getElementById('crackTimeSection');
        const crackTime = document.getElementById('crackTime');
        const crackDescription = document.getElementById('crackDescription');
        
        // Generator elements
        const lengthSlider = document.getElementById('lengthSlider');
        const lengthDisplay = document.getElementById('lengthDisplay');
        const lengthValue = document.getElementById('lengthValue');
        const generateBtn = document.getElementById('generateBtn');
        const generatedPassword = document.getElementById('generatedPassword');
        const passwordOutput = document.getElementById('passwordOutput');
        const copyBtn = document.getElementById('copyBtn');

        // Password visibility toggle
        togglePassword.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                icon.className = 'fas fa-eye';
            }
        });

        // Real-time password analysis
        passwordInput.addEventListener('input', function() {
            if (this.value.length > 0) {
                analyzePassword(this.value);
            } else {
                resetAnalysis();
            }
        });

        // Length slider
        lengthSlider.addEventListener('input', function() {
            const value = this.value;
            lengthDisplay.textContent = value;
            lengthValue.textContent = value;
        });

        // Generate password
        generateBtn.addEventListener('click', function() {
            const length = parseInt(lengthSlider.value);
            const includeUppercase = document.getElementById('includeUppercase').checked;
            const includeLowercase = document.getElementById('includeLowercase').checked;
            const includeNumbers = document.getElementById('includeNumbers').checked;
            const includeSpecial = document.getElementById('includeSpecial').checked;
            
            const password = generateSecurePassword(length, includeUppercase, includeLowercase, includeNumbers, includeSpecial);
            passwordOutput.textContent = password;
            generatedPassword.style.display = 'block';
            
            // Auto-fill and analyze
            passwordInput.value = password;
            passwordInput.type = 'text';
            togglePassword.querySelector('i').className = 'fas fa-eye-slash';
            analyzePassword(password);
        });

        // Copy to clipboard
        copyBtn.addEventListener('click', function() {
            const password = passwordOutput.textContent;
            navigator.clipboard.writeText(password).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Copied!';
                this.style.background = 'var(--cyber-green)';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.background = '';
                }, 2000);
            });
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle dropdown menu
            window.toggleDropdown = function() {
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
            
            // Auto-focus on password input
            passwordInput.focus();
        });

        // Password analysis function
        function analyzePassword(password) {
            // Check requirements
            const requirements = {
                length: password.length >= 12,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                numbers: /\d/.test(password),
                special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password),
                noCommon: !commonPasswords.includes(password.toLowerCase())
            };

            // Calculate score
            let score = 0;
            const totalRequirements = Object.keys(requirements).length;
            const metRequirements = Object.values(requirements).filter(Boolean).length;
            
            // Base score from requirements (60%)
            score += (metRequirements / totalRequirements) * 60;
            
            // Length bonus (20%)
            if (password.length >= 16) score += 20;
            else if (password.length >= 12) score += 15;
            else if (password.length >= 8) score += 5;
            
            // Character variety bonus (20%)
            const uniqueChars = new Set(password).size;
            score += Math.min((uniqueChars / password.length) * 20, 20);
            
            // Penalty for common patterns
            const commonPatterns = [
                /12345/, /qwerty/i, /abc123/, /password/i,
                /\d{5,}/, /^[a-zA-Z]+$/, /^\d+$/
            ];
            
            commonPatterns.forEach(pattern => {
                if (pattern.test(password)) score -= 15;
            });

            score = Math.max(0, Math.min(100, Math.round(score)));

            // Update UI
            updateStrengthDisplay(score, requirements, password);
            updateRequirements(requirements);
            generateSuggestions(score, requirements, password);
            updateCrackTime(score, password.length);
        }

        // Update strength meter
        function updateStrengthDisplay(score, requirements, password) {
            // Update score
            strengthScore.textContent = score + '%';
            
            // Update fill
            strengthFill.style.width = score + '%';
            
            // Set color and label based on score
            let color, label, icon;
            
            if (score < 30) {
                color = '#ff2e63';
                label = 'Very Weak';
                icon = 'fa-face-frown';
            } else if (score < 50) {
                color = '#ff9e00';
                label = 'Weak';
                icon = 'fa-face-meh';
            } else if (score < 70) {
                color = '#ffd700';
                label = 'Fair';
                icon = 'fa-face-smile';
            } else if (score < 85) {
                color = '#00ff88';
                label = 'Good';
                icon = 'fa-face-smile-beam';
            } else if (score < 95) {
                color = '#00d4ff';
                label = 'Strong';
                icon = 'fa-face-grin-stars';
            } else {
                color = '#7b2cbf';
                label = 'Very Strong';
                icon = 'fa-shield-halved';
            }
            
            strengthFill.style.background = color;
            strengthScore.style.color = color;
            strengthLabel.innerHTML = `<i class="fas ${icon}"></i> ${label}`;
            strengthLabel.style.color = color;
        }

        // Update requirements list
        function updateRequirements(requirements) {
            const reqIds = ['reqLength', 'reqUppercase', 'reqLowercase', 'reqNumbers', 'reqSpecial', 'reqNoCommon'];
            const reqKeys = ['length', 'uppercase', 'lowercase', 'numbers', 'special', 'noCommon'];
            
            reqIds.forEach((id, index) => {
                const element = document.getElementById(id);
                const icon = element.querySelector('i');
                
                if (requirements[reqKeys[index]]) {
                    element.classList.add('valid');
                    icon.className = 'fas fa-check';
                    icon.style.color = '#00ff88';
                } else {
                    element.classList.remove('valid');
                    icon.className = 'fas fa-times';
                    icon.style.color = '#ff2e63';
                }
            });
        }

        // Generate suggestions
        function generateSuggestions(score, requirements, password) {
            suggestionsList.innerHTML = '';
            const suggestions = [];
            
            if (!requirements.length) {
                suggestions.push({
                    type: 'critical',
                    text: `Add ${12 - password.length} more characters to reach minimum length`
                });
            }
            
            if (!requirements.uppercase) {
                suggestions.push({
                    type: 'important',
                    text: 'Add uppercase letters (A-Z) to increase strength'
                });
            }
            
            if (!requirements.lowercase) {
                suggestions.push({
                    type: 'important',
                    text: 'Add lowercase letters (a-z) for better variety'
                });
            }
            
            if (!requirements.numbers) {
                suggestions.push({
                    type: 'important',
                    text: 'Include numbers (0-9) to make password harder to guess'
                });
            }
            
            if (!requirements.special) {
                suggestions.push({
                    type: 'important',
                    text: 'Add special characters (!@#$%^&*) for maximum security'
                });
            }
            
            if (!requirements.noCommon) {
                suggestions.push({
                    type: 'critical',
                    text: 'This is a very common password. Choose something more unique'
                });
            }
            
            if (password.length < 16 && score < 85) {
                suggestions.push({
                    type: 'recommendation',
                    text: 'Try using 16+ characters for optimal security'
                });
            }
            
            if (new Set(password).size < password.length * 0.6) {
                suggestions.push({
                    type: 'recommendation',
                    text: 'Use more unique characters to increase complexity'
                });
            }
            
            if (suggestions.length > 0) {
                suggestionsSection.style.display = 'block';
                
                suggestions.forEach(suggestion => {
                    const div = document.createElement('div');
                    div.className = 'suggestion-item';
                    div.innerHTML = `<strong>${suggestion.type.toUpperCase()}:</strong> ${suggestion.text}`;
                    
                    // Set border color based on suggestion type
                    if (suggestion.type === 'critical') {
                        div.style.borderLeftColor = '#ff2e63';
                    } else if (suggestion.type === 'important') {
                        div.style.borderLeftColor = '#ff9e00';
                    } else {
                        div.style.borderLeftColor = '#00d4ff';
                    }
                    
                    suggestionsList.appendChild(div);
                });
            } else {
                suggestionsSection.style.display = 'none';
            }
        }

        // Update crack time estimation
        function updateCrackTime(score, length) {
            crackTimeSection.style.display = 'block';
            
            let time, description;
            
            if (score < 30) {
                time = 'Instantly';
                description = 'Can be cracked instantly by basic tools';
            } else if (score < 50) {
                time = 'Minutes';
                description = 'Would take minutes to crack on a standard computer';
            } else if (score < 70) {
                time = 'Hours';
                description = 'Would take several hours to brute force';
            } else if (score < 85) {
                time = 'Days';
                description = 'Would take days to crack with advanced tools';
            } else if (score < 95) {
                time = 'Years';
                description = 'Would take years to crack even with powerful hardware';
            } else {
                time = 'Centuries';
                description = 'Virtually uncrackable with current technology';
            }
            
            crackTime.textContent = time;
            crackDescription.textContent = description;
            
            // Set color based on score
            if (score < 50) crackTime.style.color = '#ff2e63';
            else if (score < 70) crackTime.style.color = '#ff9e00';
            else if (score < 85) crackTime.style.color = '#ffd700';
            else if (score < 95) crackTime.style.color = '#00ff88';
            else crackTime.style.color = '#00d4ff';
        }

        // Reset analysis
        function resetAnalysis() {
            strengthScore.textContent = '0%';
            strengthFill.style.width = '0%';
            strengthLabel.textContent = 'Enter a password to begin analysis';
            strengthLabel.style.color = '#a0aec0';
            
            document.querySelectorAll('.requirement-item').forEach(item => {
                item.classList.remove('valid');
                const icon = item.querySelector('i');
                icon.className = 'fas fa-times';
                icon.style.color = '#ff2e63';
            });
            
            suggestionsSection.style.display = 'none';
            crackTimeSection.style.display = 'none';
        }

        // Generate secure password
        function generateSecurePassword(length, uppercase, lowercase, numbers, special) {
            const charset = {
                uppercase: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
                lowercase: 'abcdefghijklmnopqrstuvwxyz',
                numbers: '0123456789',
                special: '!@#$%^&*()_+-=[]{}|;:,.<>?'
            };
            
            // Build character pool based on selections
            let charPool = '';
            if (uppercase) charPool += charset.uppercase;
            if (lowercase) charPool += charset.lowercase;
            if (numbers) charPool += charset.numbers;
            if (special) charPool += charset.special;
            
            // If no character types selected, use all
            if (!charPool) charPool = charset.uppercase + charset.lowercase + charset.numbers + charset.special;
            
            // Ensure at least one of each selected type
            let password = '';
            if (uppercase) password += charset.uppercase[Math.floor(Math.random() * charset.uppercase.length)];
            if (lowercase) password += charset.lowercase[Math.floor(Math.random() * charset.lowercase.length)];
            if (numbers) password += charset.numbers[Math.floor(Math.random() * charset.numbers.length)];
            if (special) password += charset.special[Math.floor(Math.random() * charset.special.length)];
            
            // Fill the rest randomly
            for (let i = password.length; i < length; i++) {
                password += charPool[Math.floor(Math.random() * charPool.length)];
            }
            
            // Shuffle the password
            return password.split('').sort(() => Math.random() - 0.5).join('');
        }
    </script>
</body>
</html>