<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: admin_login.php');
    exit();
}

// Get statistics
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE user_type = 'student'"))['count'];
$total_exams = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM exams"))['count'];
$total_attempts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM results"))['count'];
$pass_rate_result = mysqli_query($conn, "SELECT (SELECT COUNT(*) FROM results WHERE status = 'Pass') * 100.0 / (SELECT COUNT(*) FROM results) as pass_rate");
$pass_rate = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM results")) > 0 ? mysqli_fetch_assoc($pass_rate_result)['pass_rate'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExamPortal - Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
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
            transition: all 0.3s;
        }
        .admin-nav a:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        .admin-nav a.active {
            background: #764ba2;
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
            <h1>Admin Dashboard</h1>
            <p>Complete System Management</p>
        </div>

        <!-- Admin Navigation Menu -->
        <div class="admin-nav">
            <a href="admin_dashboard.php" class="active">📊 Dashboard</a>
            <a href="manage_exams.php">📝 Manage Exams</a>
            <a href="manage_questions.php">❓ Manage Questions</a>
            <a href="manage_users.php">👥 Manage Users</a>
            <a href="view_results.php">📈 View Results</a>
        </div>

        <!-- Statistics Cards -->
        <div class="admin-stats">
            <div class="stat-card">
                <h3><?php echo $total_students; ?></h3>
                <p>Total Students</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_exams; ?></h3>
                <p>Total Exams</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_attempts; ?></h3>
                <p>Total Attempts</p>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($pass_rate, 1); ?>%</h3>
                <p>Pass Rate</p>
            </div>
        </div>

        <!-- Recent Activity -->
        <h2 style="color: white; margin: 2rem 0 1rem;">Recent Exam Results</h2>
        <div class="card">
            <?php
            $recent_results = mysqli_query($conn, "SELECT r.*, e.exam_name, u.full_name FROM results r 
                                                   JOIN exams e ON r.exam_id = e.id 
                                                   JOIN users u ON r.user_id = u.id 
                                                   ORDER BY r.taken_at DESC LIMIT 10");
            if(mysqli_num_rows($recent_results) > 0):
            ?>
            <table>
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Exam</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($result = mysqli_fetch_assoc($recent_results)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($result['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($result['exam_name']); ?></td>
                        <td><?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?></td>
                        <td><?php echo number_format($result['percentage'], 2); ?>%</td>
                        <td style="color: <?php echo $result['status'] == 'Pass' ? '#28a745' : '#dc3545'; ?>">
                            <?php echo $result['status']; ?>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($result['taken_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p style="text-align: center; padding: 2rem;">No exam results yet</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
