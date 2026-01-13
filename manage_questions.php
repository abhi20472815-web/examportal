<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: admin_login.php');
    exit();
}

$message = '';
$error = '';

// Handle Add Question
if(isset($_POST['add_question'])) {
    $exam_id = intval($_POST['exam_id']);
    $question_text = mysqli_real_escape_string($conn, $_POST['question_text']);
    $option_a = mysqli_real_escape_string($conn, $_POST['option_a']);
    $option_b = mysqli_real_escape_string($conn, $_POST['option_b']);
    $option_c = mysqli_real_escape_string($conn, $_POST['option_c']);
    $option_d = mysqli_real_escape_string($conn, $_POST['option_d']);
    $correct_answer = mysqli_real_escape_string($conn, $_POST['correct_answer']);
    $marks = intval($_POST['marks']);
    
    $query = "INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer, marks) 
              VALUES ($exam_id, '$question_text', '$option_a', '$option_b', '$option_c', '$option_d', '$correct_answer', $marks)";
    if(mysqli_query($conn, $query)) {
        $message = "Question added successfully!";
    } else {
        $error = "Failed to add question.";
    }
}

// Handle Delete Question
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if(mysqli_query($conn, "DELETE FROM questions WHERE id = $id")) {
        $message = "Question deleted successfully!";
    }
}

// Get all exams for dropdown
$exams = mysqli_query($conn, "SELECT * FROM exams ORDER BY exam_name");

// Get selected exam
$selected_exam = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;

// Get questions for selected exam
if($selected_exam > 0) {
    $questions = mysqli_query($conn, "SELECT q.*, e.exam_name FROM questions q JOIN exams e ON q.exam_id = e.id WHERE q.exam_id = $selected_exam ORDER BY q.id");
} else {
    $questions = mysqli_query($conn, "SELECT q.*, e.exam_name FROM questions q JOIN exams e ON q.exam_id = e.id ORDER BY e.exam_name, q.id");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }
        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .radio-group {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        .admin-nav {
            background: white;
            padding: 1rem 2rem;
            margin-bottom: 2rem;
            border-radius: 10px;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .admin-nav a {
            padding: 0.75rem 1.5rem;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .admin-nav a.active {
            background: #764ba2;
        }
        .question-card {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid #667eea;
        }
        .correct-answer {
            color: #28a745;
            font-weight: bold;
        }
        .filter-section {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="admin_dashboard.php" class="logo">
            <svg class="logo-icon" fill="#667eea" viewBox="0 0 24 24">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
            ExamPortal Admin
        </a>
        <button class="btn-primary" onclick="location.href='logout.php'">Logout</button>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1>Manage Questions</h1>
            <p>Add, Edit, and Delete Exam Questions</p>
        </div>

        <div class="admin-nav">
            <a href="admin_dashboard.php">📊 Dashboard</a>
            <a href="manage_exams.php">📝 Manage Exams</a>
            <a href="manage_questions.php" class="active">❓ Manage Questions</a>
            <a href="manage_users.php">👥 Manage Users</a>
            <a href="view_results.php">📈 View Results</a>
        </div>

        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add New Question Form -->
        <div class="form-container">
            <h2>Add New Question</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Select Exam *</label>
                    <select name="exam_id" required>
                        <option value="">-- Select Exam --</option>
                        <?php 
                        mysqli_data_seek($exams, 0);
                        while($exam = mysqli_fetch_assoc($exams)): 
                        ?>
                        <option value="<?php echo $exam['id']; ?>"><?php echo htmlspecialchars($exam['exam_name']); ?> (<?php echo $exam['exam_code']; ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Question Text *</label>
                    <textarea name="question_text" required placeholder="Enter your question here..."></textarea>
                </div>

                <div class="options-grid">
                    <div class="form-group">
                        <label>Option A *</label>
                        <input type="text" name="option_a" required placeholder="Option A">
                    </div>
                    <div class="form-group">
                        <label>Option B *</label>
                        <input type="text" name="option_b" required placeholder="Option B">
                    </div>
                    <div class="form-group">
                        <label>Option C *</label>
                        <input type="text" name="option_c" required placeholder="Option C">
                    </div>
                    <div class="form-group">
                        <label>Option D *</label>
                        <input type="text" name="option_d" required placeholder="Option D">
                    </div>
                </div>

                <div class="form-group">
                    <label>Correct Answer *</label>
                    <div class="radio-group">
                        <label><input type="radio" name="correct_answer" value="A" required> A</label>
                        <label><input type="radio" name="correct_answer" value="B"> B</label>
                        <label><input type="radio" name="correct_answer" value="C"> C</label>
                        <label><input type="radio" name="correct_answer" value="D"> D</label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Marks</label>
                    <input type="number" name="marks" value="1" min="1" max="10">
                </div>

                <button type="submit" name="add_question" class="btn-primary">Add Question</button>
            </form>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET">
                <label><strong>Filter by Exam:</strong></label>
                <select name="exam_id" onchange="this.form.submit()" style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd; margin-left: 1rem;">
                    <option value="0">-- All Exams --</option>
                    <?php 
                    mysqli_data_seek($exams, 0);
                    while($exam = mysqli_fetch_assoc($exams)): 
                    ?>
                    <option value="<?php echo $exam['id']; ?>" <?php echo $selected_exam == $exam['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($exam['exam_name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </form>
        </div>

        <!-- Existing Questions -->
        <h2 style="color: white; margin: 2rem 0 1rem;">
            Existing Questions <?php echo $selected_exam > 0 ? '(Filtered)' : '(All)'; ?>
        </h2>
        
        <?php if(mysqli_num_rows($questions) > 0): ?>
            <?php while($q = mysqli_fetch_assoc($questions)): ?>
            <div class="question-card">
                <div style="display: flex; justify-content: space-between; align-items: start;">
                    <div style="flex: 1;">
                        <p><strong>Exam:</strong> <?php echo htmlspecialchars($q['exam_name']); ?></p>
                        <p style="margin: 1rem 0; font-size: 1.1rem;"><strong>Q:</strong> <?php echo htmlspecialchars($q['question_text']); ?></p>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; margin: 1rem 0;">
                            <p class="<?php echo $q['correct_answer'] == 'A' ? 'correct-answer' : ''; ?>">
                                A. <?php echo htmlspecialchars($q['option_a']); ?>
                            </p>
                            <p class="<?php echo $q['correct_answer'] == 'B' ? 'correct-answer' : ''; ?>">
                                B. <?php echo htmlspecialchars($q['option_b']); ?>
                            </p>
                            <p class="<?php echo $q['correct_answer'] == 'C' ? 'correct-answer' : ''; ?>">
                                C. <?php echo htmlspecialchars($q['option_c']); ?>
                            </p>
                            <p class="<?php echo $q['correct_answer'] == 'D' ? 'correct-answer' : ''; ?>">
                                D. <?php echo htmlspecialchars($q['option_d']); ?>
                            </p>
                        </div>
                        <p><strong>Correct Answer:</strong> <span class="correct-answer"><?php echo $q['correct_answer']; ?></span> | <strong>Marks:</strong> <?php echo $q['marks']; ?></p>
                    </div>
                    <button class="btn-delete" onclick="if(confirm('Delete this question?')) location.href='manage_questions.php?delete=<?php echo $q['id']; ?>&exam_id=<?php echo $selected_exam; ?>'">Delete</button>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card" style="text-align: center; padding: 3rem;">
                <p>No questions found. Add some questions above.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>