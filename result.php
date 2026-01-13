<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'student') {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get specific result if ID is provided
if(isset($_GET['result_id'])) {
    $result_id = intval($_GET['result_id']);
    $query = "SELECT r.*, e.exam_name, e.passing_marks 
              FROM results r 
              JOIN exams e ON r.exam_id = e.id 
              WHERE r.id = $result_id AND r.user_id = $user_id";
} else {
    // Get all results
    $query = "SELECT r.*, e.exam_name, e.passing_marks 
              FROM results r 
              JOIN exams e ON r.exam_id = e.id 
              WHERE r.user_id = $user_id 
              ORDER BY r.taken_at DESC";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExamPortal - Results</title>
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
        <?php if(isset($_GET['result_id']) && mysqli_num_rows($result) == 1): ?>
            <?php $res = mysqli_fetch_assoc($result); ?>
            <div class="result-card">
                <h1>Exam Result</h1>
                <h2><?php echo htmlspecialchars($res['exam_name']); ?></h2>
                
                <div class="result-score"><?php echo $res['score']; ?>/<?php echo $res['total_questions']; ?></div>
                
                <div class="result-status <?php echo strtolower($res['status']); ?>">
                    <?php echo $res['status'] == 'Pass' ? '✅ PASSED' : '❌ FAILED'; ?>
                </div>
                
                <div class="result-details">
                    <p><strong>Percentage:</strong> <?php echo number_format($res['percentage'], 2); ?>%</p>
                    <p><strong>Passing Marks:</strong> <?php echo $res['passing_marks']; ?>/<?php echo $res['total_questions']; ?></p>
                    <p><strong>Your Score:</strong> <?php echo $res['score']; ?>/<?php echo $res['total_questions']; ?></p>
                    <p><strong>Date:</strong> <?php echo date('F d, Y h:i A', strtotime($res['taken_at'])); ?></p>
                </div>
                
                <button class="btn-primary" onclick="location.href='student_dashboard.php'" style="margin-top: 2rem;">
                    Back to Dashboard
                </button>
                <button class="btn-primary" onclick="window.print()" style="margin-left: 1rem; background: #28a745;">
                    Print Result
                </button>
            </div>
        <?php else: ?>
            <div class="header-section">
                <h1>My Exam Results</h1>
                <p>View all your exam performance records</p>
            </div>

            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>Exam Name</th>
                                <th>Score</th>
                                <th>Percentage</th>
                                <th>Status</th>
                                <th>Date Taken</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($res = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($res['exam_name']); ?></td>
                                <td><?php echo $res['score']; ?>/<?php echo $res['total_questions']; ?></td>
                                <td><?php echo number_format($res['percentage'], 2); ?>%</td>
                                <td style="color: <?php echo $res['status'] == 'Pass' ? '#28a745' : '#dc3545'; ?>; font-weight: bold;">
                                    <?php echo $res['status']; ?>
                                </td>
                                <td><?php echo date('M d, Y h:i A', strtotime($res['taken_at'])); ?></td>
                                <td>
                                    <button class="btn-primary" style="padding: 0.5rem 1rem;" 
                                            onclick="location.href='result.php?result_id=<?php echo $res['id']; ?>'">
                                        View Details
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="card" style="text-align: center; padding: 3rem;">
                    <h3>No Results Yet</h3>
                    <p>You haven't taken any exams yet. Start your first exam!</p>
                    <button class="btn-primary" onclick="location.href='student_dashboard.php'" style="margin-top: 1rem;">
                        Go to Dashboard
                    </button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>