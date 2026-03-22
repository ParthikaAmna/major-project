<?php
session_start();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page with a message
    header("Location: login.html?msg=Please login to attempt the quiz");
    exit();
}

// Check if user is admin
$isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
if ($isAdmin) {
    // Redirect admin to admin dashboard
    header("Location: admin_dashboard.php");
    exit();
}

$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$userInitial = strtoupper(substr($userName, 0, 1));

// Load quiz questions from database
include 'db_connect.php';

// First check how many questions exist
$count_sql = "SELECT COUNT(*) as total FROM quiz_questions";
$count_result = mysqli_query($conn, $count_sql);
$count_row = mysqli_fetch_assoc($count_result);
$total_available = $count_row['total'];

if ($total_available == 0) {
    die("<script>alert('No quiz questions found in database. Please contact admin to add questions.'); window.location.href='index.php';</script>");
}

// Load questions (up to 10, or all if less than 10)
$limit = min(10, $total_available);
$sql = "SELECT * FROM quiz_questions ORDER BY RAND() LIMIT $limit";
$result = mysqli_query($conn, $sql);

// Store questions with sequential numbering
$questions = [];
$qIndex = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $qIndex++;
    $questions[] = [
        'qnum' => $qIndex,
        'id' => $row['id'],
        'question' => $row['question'],
        'option_a' => $row['option_a'],
        'option_b' => $row['option_b'],
        'option_c' => $row['option_c'],
        'option_d' => $row['option_d'],
        'correct_answer' => $row['correct_answer']
    ];
}
$totalQuestions = count($questions);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>CyberQuiz | CyberGuard</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        .quiz-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .quiz-main {
            flex: 1;
            padding: 40px 20px;
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
        }
        
        .quiz-card {
            background: rgba(15, 20, 35, 0.95);
            border-radius: 20px;
            border: 1px solid rgba(0, 212, 255, 0.3);
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(10px);
            padding: 40px;
        }
        
        .quiz-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(0, 212, 255, 0.2);
        }
        
        .quiz-header .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .quiz-header .logo i {
            color: var(--cyber-blue);
            font-size: 3rem;
            filter: drop-shadow(0 0 10px var(--cyber-blue));
        }
        
        .quiz-progress {
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #a0aec0;
        }
        
        .progress-bar {
            flex: 1;
            height: 6px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 3px;
            margin: 0 15px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--cyber-blue), var(--cyber-purple));
            width: 0%;
            transition: width 0.5s ease;
        }
        
        .question-box {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            border-left: 4px solid var(--cyber-blue);
            animation: slideIn 0.5s ease;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .question-number {
            display: inline-block;
            background: var(--cyber-blue);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }
        
        .question-text {
            font-size: 1.3rem;
            margin-bottom: 25px;
            line-height: 1.6;
            color: white;
        }
        
        .options-grid {
            display: grid;
            gap: 15px;
        }
        
        .option-label {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 18px 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .option-label:hover {
            background: rgba(0, 212, 255, 0.1);
            border-color: var(--cyber-blue);
            transform: translateX(5px);
        }
        
        .option-label.selected {
            background: rgba(0, 212, 255, 0.15);
            border-color: var(--cyber-blue);
            box-shadow: 0 0 20px rgba(0, 212, 255, 0.2);
        }
        
        .option-letter {
            width: 36px;
            height: 36px;
            background: rgba(0, 212, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--cyber-blue);
        }
        
        .option-label.selected .option-letter {
            background: var(--cyber-blue);
            color: white;
        }
        
        .option-text {
            flex: 1;
            color: #e2e8f0;
        }
        
        .quiz-controls {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .quiz-btn {
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .prev-btn {
            background: rgba(255, 255, 255, 0.1);
            color: #a0aec0;
        }
        
        .prev-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        
        .next-btn {
            background: linear-gradient(90deg, var(--cyber-blue), var(--cyber-purple));
            color: white;
        }
        
        .next-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 212, 255, 0.4);
        }
        
        .submit-btn {
            background: linear-gradient(90deg, #4ECDC4, #00d4ff);
            color: white;
            padding: 18px 50px;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin: 40px auto 0;
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(78, 205, 196, 0.4);
        }
        
        .quiz-footer {
            text-align: center;
            margin-top: 30px;
            color: #a0aec0;
            font-size: 0.95rem;
        }
        
        .quiz-footer a {
            color: var(--cyber-blue);
            text-decoration: none;
        }
        
        .quiz-footer a:hover {
            text-decoration: underline;
        }
        
        .time-remaining {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #FFD166;
            background: rgba(255, 209, 102, 0.1);
            padding: 10px 20px;
            border-radius: 20px;
            margin: 20px auto;
            max-width: 200px;
        }
        
        @media (max-width: 768px) {
            .quiz-card {
                padding: 25px 20px;
                margin: 20px;
            }
            
            .question-text {
                font-size: 1.1rem;
            }
            
            .quiz-controls {
                flex-direction: column;
                gap: 15px;
            }
            
            .quiz-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body class="quiz-container">
    <!-- Navigation -->
    <div class="navbar">
        <div class="container">
            <div class="logo">
                <i class="fas fa-shield-alt"></i>
                <span class="cyber-text">CYBER</span><span class="guard-text">GUARD</span>
                <div class="pulse-dot"></div>
            </div>
            
            <div class="nav-links">
                <a href="index.php" class="nav-link">
                    <i class="fas fa-home"></i> 
                    <span>Home</span>
                </a>
                <a href="quiz.php" class="nav-link active">
                    <i class="fas fa-question-circle"></i> 
                    <span>Quiz</span>
                </a>
                
                <div class="user-dropdown">
                    <div class="user-avatar" onclick="toggleDropdown()">
                        <?php echo $userInitial; ?>
                    </div>
                    <div id="userDropdown" class="dropdown-content">
                        <div class="dropdown-header">
                            <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
                            <div class="user-email"><?php echo htmlspecialchars($userEmail); ?></div>
                        </div>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Quiz Content -->
    <div class="quiz-main">
        <div class="quiz-card">
            <!-- Quiz Header -->
            <div class="quiz-header">
                <div class="logo">
                    <i class="fas fa-brain"></i>
                    <span class="cyber-text">CYBER</span><span class="guard-text">QUIZ</span>
                </div>
                <p class="subtitle">Test Your Cyber Security Knowledge (<?php echo $totalQuestions; ?> Questions)</p>
                
                <div class="quiz-progress">
                    <span>Question <span id="currentQuestion">1</span> of <span id="totalQuestionsDisplay"><?php echo $totalQuestions; ?></span></span>
                    <div class="progress-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <span id="scoreDisplay">Score: 0/0</span>
                </div>
                
                <div class="time-remaining">
                    <i class="fas fa-clock"></i>
                    <span>Time: <span id="timer">10:00</span></span>
                </div>
            </div>

            <!-- Quiz Form -->
            <form id="quizForm">
                <?php 
                foreach ($questions as $index => $question): 
                    $qNum = $question['qnum'];
                    $isFirst = ($qNum == 1);
                ?>
                <!-- Question <?php echo $qNum; ?> -->
                <div class="question-box" id="question<?php echo $qNum; ?>" <?php echo !$isFirst ? 'style="display: none;"' : ''; ?> data-correct="<?php echo htmlspecialchars($question['correct_answer']); ?>" data-question-num="<?php echo $qNum; ?>">
                    <div class="question-number">Question <?php echo $qNum; ?> of <?php echo $totalQuestions; ?></div>
                    <div class="question-text">
                        <?php echo htmlspecialchars($question['question']); ?>
                    </div>
                    <div class="options-grid">
                        <label class="option-label">
                            <input type="radio" name="q<?php echo $qNum; ?>" value="a" hidden>
                            <div class="option-letter">A</div>
                            <div class="option-text"><?php echo htmlspecialchars($question['option_a']); ?></div>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q<?php echo $qNum; ?>" value="b" hidden>
                            <div class="option-letter">B</div>
                            <div class="option-text"><?php echo htmlspecialchars($question['option_b']); ?></div>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q<?php echo $qNum; ?>" value="c" hidden>
                            <div class="option-letter">C</div>
                            <div class="option-text"><?php echo htmlspecialchars($question['option_c']); ?></div>
                        </label>
                        <label class="option-label">
                            <input type="radio" name="q<?php echo $qNum; ?>" value="d" hidden>
                            <div class="option-letter">D</div>
                            <div class="option-text"><?php echo htmlspecialchars($question['option_d']); ?></div>
                        </label>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Quiz Controls -->
                <div class="quiz-controls">
                    <button type="button" class="quiz-btn prev-btn" id="prevBtn" disabled>
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button type="button" class="quiz-btn next-btn" id="nextBtn">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

                <!-- Submit Button (Initially Hidden) -->
                <button type="button" class="submit-btn" id="submitBtn" style="display: none;">
                    <i class="fas fa-paper-plane"></i> Submit Quiz
                </button>
            </form>

            <div class="quiz-footer">
                <p><i class="fas fa-shield-alt"></i> All quiz data is securely processed</p>
                <p><a href="index.php"><i class="fas fa-home"></i> Back to Home</a></p>
            </div>
        </div>
    </div>

    <!-- Scanning Animation -->
    <div class="scanning-animation">
        <div class="scan-line"></div>
    </div>

    <script>
        // Quiz Navigation System
        let currentQuestion = 1;
        const totalQuestions = <?php echo $totalQuestions; ?>;
        const answers = {};
        let timer = 10 * 60; // 10 minutes in seconds
        let isNavigating = false; // Prevent double-navigation

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateProgress();
            startTimer();
            setupEventListeners();
            updateNavigation();
        });

        // Timer Function
        function startTimer() {
            const timerInterval = setInterval(() => {
                timer--;
                const minutes = Math.floor(timer / 60);
                const seconds = timer % 60;
                document.getElementById('timer').textContent = 
                    `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
                if (timer <= 0) {
                    clearInterval(timerInterval);
                    submitQuiz();
                }
            }, 1000);
        }

        // Setup Event Listeners
        function setupEventListeners() {
            // Option selection
            document.querySelectorAll('.option-label').forEach(label => {
                label.addEventListener('click', function(e) {
                    // Prevent event bubbling
                    e.stopPropagation();
                    
                    const questionBox = this.closest('.question-box');
                    const questionId = questionBox.id.replace('question', '');
                    const input = this.querySelector('input');
                    const value = input.value;
                    
                    // Store answer
                    answers[questionId] = value;
                    
                    // Update UI
                    document.querySelectorAll(`#question${questionId} .option-label`).forEach(opt => {
                        opt.classList.remove('selected');
                    });
                    this.classList.add('selected');
                    
                    // Update score display immediately
                    updateProgress();
                    
                    // Auto-advance to next question after selection (with protection)
                    if (currentQuestion < totalQuestions && !isNavigating) {
                        isNavigating = true;
                        setTimeout(() => {
                            nextQuestion();
                            isNavigating = false;
                        }, 500);
                    }
                });
            });

            // Navigation buttons
            document.getElementById('prevBtn').addEventListener('click', function() {
                if (!isNavigating) {
                    isNavigating = true;
                    prevQuestion();
                    setTimeout(() => { isNavigating = false; }, 300);
                }
            });
            
            document.getElementById('nextBtn').addEventListener('click', function() {
                if (!isNavigating) {
                    isNavigating = true;
                    nextQuestion();
                    setTimeout(() => { isNavigating = false; }, 300);
                }
            });
            
            document.getElementById('submitBtn').addEventListener('click', submitQuiz);
        }

        // Navigation Functions
        function nextQuestion() {
            if (currentQuestion < totalQuestions) {
                // Hide current question
                const currentBox = document.getElementById(`question${currentQuestion}`);
                if (currentBox) {
                    currentBox.style.display = 'none';
                }
                
                // Move to next question
                currentQuestion++;
                
                // Show next question
                const nextBox = document.getElementById(`question${currentQuestion}`);
                if (nextBox) {
                    nextBox.style.display = 'block';
                }
                
                updateNavigation();
                updateProgress();
            }
        }

        function prevQuestion() {
            if (currentQuestion > 1) {
                // Hide current question
                const currentBox = document.getElementById(`question${currentQuestion}`);
                if (currentBox) {
                    currentBox.style.display = 'none';
                }
                
                // Move to previous question
                currentQuestion--;
                
                // Show previous question  
                const prevBox = document.getElementById(`question${currentQuestion}`);
                if (prevBox) {
                    prevBox.style.display = 'block';
                }
                
                updateNavigation();
                updateProgress();
            }
        }

        function updateNavigation() {
            // Update question counter
            document.getElementById('currentQuestion').textContent = currentQuestion;
            
            // Update buttons
            document.getElementById('prevBtn').disabled = currentQuestion === 1;
            
            if (currentQuestion === totalQuestions) {
                document.getElementById('nextBtn').style.display = 'none';
                document.getElementById('submitBtn').style.display = 'flex';
            } else {
                document.getElementById('nextBtn').style.display = 'flex';
                document.getElementById('submitBtn').style.display = 'none';
            }
        }

        function updateProgress() {
            const progress = (currentQuestion / totalQuestions) * 100;
            document.getElementById('progressFill').style.width = `${progress}%`;
            
            // Calculate and display current score
            const score = calculateScore();
            const answered = Object.keys(answers).length;
            document.getElementById('scoreDisplay').textContent = `Score: ${score}/${answered}`;
        }

        function calculateScore() {
            let score = 0;
            
            // Loop through all questions and check answers
            for (let i = 1; i <= totalQuestions; i++) {
                const questionBox = document.getElementById(`question${i}`);
                if (questionBox && answers[i]) {
                    const correctAnswer = questionBox.getAttribute('data-correct');
                    if (answers[i] === correctAnswer) {
                        score++;
                    }
                }
            }
            
            return score;
        }

        function submitQuiz() {
            const score = calculateScore();
            const percentage = (score / totalQuestions) * 100;
            
            // Collect all question details for review
            const reviewData = [];
            for (let i = 1; i <= totalQuestions; i++) {
                const questionBox = document.getElementById(`question${i}`);
                if (!questionBox) {
                    console.error(`Question ${i} not found!`);
                    continue;
                }
                
                const questionText = questionBox.querySelector('.question-text').textContent.trim();
                const correctAnswer = questionBox.getAttribute('data-correct');
                const userAnswer = answers[i] || '';
                
                // Get all options
                const options = {};
                questionBox.querySelectorAll('.option-label').forEach(opt => {
                    const letter = opt.querySelector('.option-letter').textContent.trim().toLowerCase();
                    const text = opt.querySelector('.option-text').textContent.trim();
                    options[letter] = text;
                });
                
                reviewData.push({
                    question: questionText,
                    options: options,
                    correctAnswer: correctAnswer,
                    userAnswer: userAnswer,
                    isCorrect: userAnswer === correctAnswer
                });
            }
            
            // Store result in localStorage
            localStorage.setItem('quizScore', score);
            localStorage.setItem('quizTotal', totalQuestions);
            localStorage.setItem('quizPercentage', percentage.toFixed(2));
            localStorage.setItem('quizReview', JSON.stringify(reviewData));
            
            // Redirect to results page
            window.location.href = 'quiz_result.html';
        }

        // Auto-save progress
        window.addEventListener('beforeunload', function() {
            localStorage.setItem('quizProgress', JSON.stringify({
                currentQuestion,
                answers,
                timer
            }));
        });

        // Load saved progress
        const savedProgress = localStorage.getItem('quizProgress');
        if (savedProgress) {
            const progress = JSON.parse(savedProgress);
            if (confirm('Would you like to continue where you left off?')) {
                currentQuestion = progress.currentQuestion;
                Object.assign(answers, progress.answers);
                timer = progress.timer;
                
                // Restore selections
                for (const [questionId, answer] of Object.entries(answers)) {
                    const input = document.querySelector(`#question${questionId} input[value="${answer}"]`);
                    if (input) {
                        input.checked = true;
                        input.closest('.option-label').classList.add('selected');
                    }
                }
            } else {
                localStorage.removeItem('quizProgress');
            }
        }
        
        // Dropdown functionality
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
