<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

// Get all exams
$exams_query = "SELECT * FROM exams ORDER BY exam_name";
$exams_result = mysqli_query($conn, $exams_query);

// Get user's results
$results_query = "SELECT r.*, e.exam_name FROM results r 
                  JOIN exams e ON r.exam_id = e.id 
                  WHERE r.user_id = $user_id 
                  ORDER BY r.taken_at DESC";
$results = mysqli_query($conn, $results_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExamPortal - Student Dashboard</title>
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
        <ul class="nav-links">
            <li><a href="student_dashboard.php">Dashboard</a></li>
            <li><a href="result.php">My Results</a></li>
        </ul>
        <button class="btn-primary" onclick="location.href='logout.php'">Logout</button>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1>Welcome, <?php echo htmlspecialchars($full_name); ?>!</h1>
            <p>Select an exam to begin your test</p>
        </div>

        <h2 style="color: white; margin-bottom: 1rem;">Available Exams</h2>
        <div class="dashboard-grid">
            <?php while($exam = mysqli_fetch_assoc($exams_result)): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($exam['exam_name']); ?></h3>
                <p><?php echo htmlspecialchars($exam['description']); ?></p>
                
                <div class="exam-info">
                    <span>⏱️ <?php echo $exam['duration']; ?> minutes</span>
                    <span>📝 <?php echo $exam['total_questions']; ?> questions</span>
                </div>
                
                <div class="exam-info">
                    <span>✅ Pass: <?php echo $exam['passing_marks']; ?>/<?php echo $exam['total_questions']; ?></span>
                    <span>📊 Code: <?php echo $exam['exam_code']; ?></span>
                </div>
                
                <button class="btn-take-exam" onclick="location.href='take_exam.php?exam_id=<?php echo $exam['id']; ?>'">
                    Start Exam
                </button>
            </div>
            <?php endwhile; ?>
        </div>

        <?php if(mysqli_num_rows($results) > 0): ?>
        <h2 style="color: white; margin: 3rem 0 1rem;">Recent Results</h2>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Exam</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php mysqli_data_seek($results, 0); ?>
                    <?php while($result = mysqli_fetch_assoc($results)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($result['exam_name']); ?></td>
                        <td><?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?></td>
                        <td><?php echo $result['percentage']; ?>%</td>
                        <td style="color: <?php echo $result['status'] == 'Pass' ? '#28a745' : '#dc3545'; ?>">
                            <?php echo $result['status']; ?>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($result['taken_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>