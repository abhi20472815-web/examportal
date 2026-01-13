<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header('Location: index.php');
    exit();
}

$exam_id = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;

// Get exam details
$exam_query = "SELECT * FROM exams WHERE id = $exam_id";
$exam_result = mysqli_query($conn, $exam_query);
$exam = mysqli_fetch_assoc($exam_result);

if(!$exam) {
    header('Location: student_dashboard.php');
    exit();
}

// Get questions
$questions_query = "SELECT * FROM questions WHERE exam_id = $exam_id ORDER BY id";
$questions_result = mysqli_query($conn, $questions_query);

// Handle exam submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_exam'])) {
    $score = 0;
    $total_questions = $exam['total_questions'];
    
    // Calculate score
    mysqli_data_seek($questions_result, 0);
    while($question = mysqli_fetch_assoc($questions_result)) {
        $question_id = $question['id'];
        if(isset($_POST['answer_' . $question_id])) {
            if($_POST['answer_' . $question_id] == $question['correct_answer']) {
                $score += $question['marks'];
            }
        }
    }
    
    $percentage = ($score / $total_questions) * 100;
    $status = $score >= $exam['passing_marks'] ? 'Pass' : 'Fail';
    
    // Save result
    $user_id = $_SESSION['user_id'];
    $insert_result = "INSERT INTO results (user_id, exam_id, score, total_questions, percentage, status) 
                      VALUES ($user_id, $exam_id, $score, $total_questions, $percentage, '$status')";
    mysqli_query($conn, $insert_result);
    
    header('Location: result.php?result_id=' . mysqli_insert_id($conn));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExamPortal - <?php echo htmlspecialchars($exam['exam_name']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <a href="student_dashboard.php" class="logo">
            <svg class="logo-icon" fill="#667eea" viewBox="0 0 24 24">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
            ExamPortal
        </a>
        <div class="timer" id="timer"><?php echo $exam['duration']; ?>:00</div>
    </nav>

    <div class="container">
        <div class="exam-container">
            <div class="exam-header">
                <div>
                    <h2><?php echo htmlspecialchars($exam['exam_name']); ?></h2>
                    <p>Total Questions: <?php echo $exam['total_questions']; ?> | Time: <?php echo $exam['duration']; ?> minutes</p>
                </div>
            </div>

            <form method="POST" id="examForm" action="">
                <?php 
                $q_num = 1;
                mysqli_data_seek($questions_result, 0);
                while($question = mysqli_fetch_assoc($questions_result)): 
                ?>
                <div class="question-card">
                    <div class="question-number">Question <?php echo $q_num++; ?></div>
                    <div class="question-text"><?php echo htmlspecialchars($question['question_text']); ?></div>
                    
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answer_<?php echo $question['id']; ?>" value="A" required>
                            A. <?php echo htmlspecialchars($question['option_a']); ?>
                        </label>
                        <label class="option">
                            <input type="radio" name="answer_<?php echo $question['id']; ?>" value="B">
                            B. <?php echo htmlspecialchars($question['option_b']); ?>
                        </label>
                        <label class="option">
                            <input type="radio" name="answer_<?php echo $question['id']; ?>" value="C">
                            C. <?php echo htmlspecialchars($question['option_c']); ?>
                        </label>
                        <label class="option">
                            <input type="radio" name="answer_<?php echo $question['id']; ?>" value="D">
                            D. <?php echo htmlspecialchars($question['option_d']); ?>
                        </label>
                    </div>
                </div>
                <?php endwhile; ?>

                <div class="exam-navigation">
                    <button type="submit" name="submit_exam" class="btn-nav btn-submit" onclick="return confirm('Are you sure you want to submit the exam?')">
                        Submit Exam
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Timer functionality
    let timeLeft = <?php echo $exam['duration'] * 60; ?>; // Convert minutes to seconds
    
    function updateTimer() {
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;
        
        document.getElementById('timer').textContent = 
            (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
        
        if(timeLeft <= 0) {
            alert('Time is up! Your exam will be submitted automatically.');
            document.getElementById('examForm').submit();
        } else if(timeLeft <= 300 && timeLeft % 60 === 0) {
            alert(Math.floor(timeLeft / 60) + ' minutes remaining!');
        }
        
        timeLeft--;
    }
    
    setInterval(updateTimer, 1000);
    
    // Add selected class to options
    document.querySelectorAll('.option input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', function() {
            // Remove selected class from all options in this question
            this.closest('.options').querySelectorAll('.option').forEach(opt => {
                opt.classList.remove('selected');
            });
            // Add selected class to chosen option
            this.closest('.option').classList.add('selected');
        });
    });
    </script>
</body>
</html>