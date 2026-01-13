<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: admin_login.php');
    exit();
}

// Get filter parameters
$student_filter = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;
$exam_filter = isset($_GET['exam_id']) ? intval($_GET['exam_id']) : 0;
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Build query with filters
$where_clauses = [];
if($student_filter > 0) {
    $where_clauses[] = "r.user_id = $student_filter";
}
if($exam_filter > 0) {
    $where_clauses[] = "r.exam_id = $exam_filter";
}
if($status_filter && ($status_filter == 'Pass' || $status_filter == 'Fail')) {
    $status_filter_safe = mysqli_real_escape_string($conn, $status_filter);
    $where_clauses[] = "r.status = '$status_filter_safe'";
}

$where_sql = !empty($where_clauses) ? 'WHERE ' . implode(' AND ', $where_clauses) : '';

// Get results
$results_query = "SELECT r.*, e.exam_name, u.username, u.full_name 
                  FROM results r 
                  JOIN exams e ON r.exam_id = e.id 
                  JOIN users u ON r.user_id = u.id 
                  $where_sql
                  ORDER BY r.taken_at DESC";
$results = mysqli_query($conn, $results_query);

// Check for query errors
if(!$results) {
    die("Database query failed: " . mysqli_error($conn));
}

// Get students and exams for filters
$students = mysqli_query($conn, "SELECT id, username, full_name FROM users WHERE user_type = 'student' ORDER BY full_name");
$exams = mysqli_query($conn, "SELECT id, exam_name, exam_code FROM exams ORDER BY exam_name");

// Calculate statistics safely
$total_results = $results ? mysqli_num_rows($results) : 0;

// For pass count - need to handle WHERE clause properly
if(!empty($where_clauses)) {
    $pass_where = 'WHERE ' . implode(' AND ', $where_clauses) . " AND r.status = 'Pass'";
} else {
    $pass_where = "WHERE r.status = 'Pass'";
}
$pass_query = "SELECT COUNT(*) as count FROM results r 
               JOIN exams e ON r.exam_id = e.id 
               JOIN users u ON r.user_id = u.id 
               $pass_where";
$pass_result = mysqli_query($conn, $pass_query);
$pass_count = $pass_result ? mysqli_fetch_assoc($pass_result)['count'] : 0;

// For fail count
if(!empty($where_clauses)) {
    $fail_where = 'WHERE ' . implode(' AND ', $where_clauses) . " AND r.status = 'Fail'";
} else {
    $fail_where = "WHERE r.status = 'Fail'";
}
$fail_query = "SELECT COUNT(*) as count FROM results r 
               JOIN exams e ON r.exam_id = e.id 
               JOIN users u ON r.user_id = u.id 
               $fail_where";
$fail_result = mysqli_query($conn, $fail_query);
$fail_count = $fail_result ? mysqli_fetch_assoc($fail_result)['count'] : 0;

// Average percentage
$avg_query = "SELECT AVG(r.percentage) as avg FROM results r 
              JOIN exams e ON r.exam_id = e.id 
              JOIN users u ON r.user_id = u.id 
              $where_sql";
$avg_result = mysqli_query($conn, $avg_query);
$avg_row = $avg_result ? mysqli_fetch_assoc($avg_result) : null;
$avg_percentage = ($avg_row && $avg_row['avg']) ? $avg_row['avg'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Results - Admin</title>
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
        }
        .admin-nav a.active {
            background: #764ba2;
        }
        .filter-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .filter-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 1rem;
            align-items: end;
        }
        .filter-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
        }
        .filter-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .stats-mini {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-mini {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }
        .stat-mini h3 {
            font-size: 2rem;
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        .stat-mini p {
            color: #666;
            font-weight: 500;
        }
        .export-btn {
            background: #28a745;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .export-btn:hover {
            background: #218838;
        }
        @media (max-width: 768px) {
            .filter-row {
                grid-template-columns: 1fr;
            }
            .stats-mini {
                grid-template-columns: 1fr 1fr;
            }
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
            <h1>View Results</h1>
            <p>Comprehensive Exam Results and Analytics</p>
        </div>

        <div class="admin-nav">
            <a href="admin_dashboard.php">📊 Dashboard</a>
            <a href="manage_exams.php">📝 Manage Exams</a>
            <a href="manage_questions.php">❓ Manage Questions</a>
            <a href="manage_users.php">👥 Manage Users</a>
            <a href="view_results.php" class="active">📈 View Results</a>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <h3 style="margin-bottom: 1rem;">Filter Results</h3>
            <form method="GET">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>Student</label>
                        <select name="student_id">
                            <option value="0">All Students</option>
                            <?php while($student = mysqli_fetch_assoc($students)): ?>
                            <option value="<?php echo $student['id']; ?>" <?php echo $student_filter == $student['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($student['full_name']); ?> (<?php echo htmlspecialchars($student['username']); ?>)
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Exam</label>
                        <select name="exam_id">
                            <option value="0">All Exams</option>
                            <?php while($exam = mysqli_fetch_assoc($exams)): ?>
                            <option value="<?php echo $exam['id']; ?>" <?php echo $exam_filter == $exam['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($exam['exam_name']); ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="">All Status</option>
                            <option value="Pass" <?php echo $status_filter == 'Pass' ? 'selected' : ''; ?>>Pass</option>
                            <option value="Fail" <?php echo $status_filter == 'Fail' ? 'selected' : ''; ?>>Fail</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <button type="submit" class="btn-primary">Apply Filters</button>
                    </div>
                </div>
            </form>
            
            <div style="margin-top: 1rem; display: flex; gap: 1rem;">
                <a href="view_results.php" class="btn-primary" style="text-decoration: none; padding: 0.75rem 1.5rem;">Clear Filters</a>
                <button onclick="window.print()" class="export-btn">🖨️ Print Report</button>
            </div>
        </div>

        <!-- Statistics Mini Cards -->
        <div class="stats-mini">
            <div class="stat-mini">
                <h3><?php echo $total_results; ?></h3>
                <p>Total Results</p>
            </div>
            <div class="stat-mini">
                <h3 style="color: #28a745;"><?php echo $pass_count; ?></h3>
                <p>Passed</p>
            </div>
            <div class="stat-mini">
                <h3 style="color: #dc3545;"><?php echo $fail_count; ?></h3>
                <p>Failed</p>
            </div>
            <div class="stat-mini">
                <h3 style="color: #ffc107;"><?php echo $avg_percentage ? number_format($avg_percentage, 1) . '%' : 'N/A'; ?></h3>
                <p>Avg Score</p>
            </div>
        </div>

        <!-- Results Table -->
        <h2 style="color: white; margin: 2rem 0 1rem;">
            <?php echo ($student_filter || $exam_filter || $status_filter) ? 'Filtered Results' : 'All Results'; ?>
        </h2>
        
        <div class="card">
            <?php if($total_results > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Exam</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Status</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    mysqli_data_seek($results, 0);
                    while($result = mysqli_fetch_assoc($results)): 
                    ?>
                    <tr>
                        <td><?php echo $result['id']; ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($result['full_name']); ?></strong><br>
                            <small><?php echo htmlspecialchars($result['username']); ?></small>
                        </td>
                        <td><?php echo htmlspecialchars($result['exam_name']); ?></td>
                        <td><strong><?php echo $result['score']; ?>/<?php echo $result['total_questions']; ?></strong></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="width: 100px; height: 20px; background: #e0e0e0; border-radius: 10px; overflow: hidden;">
                                    <div style="width: <?php echo $result['percentage']; ?>%; height: 100%; background: <?php echo $result['status'] == 'Pass' ? '#28a745' : '#dc3545'; ?>;"></div>
                                </div>
                                <span><strong><?php echo number_format($result['percentage'], 2); ?>%</strong></span>
                            </div>
                        </td>
                        <td>
                            <span style="padding: 0.5rem 1rem; border-radius: 20px; font-weight: bold; background: <?php echo $result['status'] == 'Pass' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $result['status'] == 'Pass' ? '#155724' : '#721c24'; ?>;">
                                <?php echo $result['status'] == 'Pass' ? '✅ Pass' : '❌ Fail'; ?>
                            </span>
                        </td>
                        <td>
                            <?php echo date('M d, Y', strtotime($result['taken_at'])); ?><br>
                            <small><?php echo date('h:i A', strtotime($result['taken_at'])); ?></small>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div style="text-align: center; padding: 3rem;">
                <h3>No Results Found</h3>
                <p>Try adjusting your filters or check back later.</p>
                <?php if(!$student_filter && !$exam_filter && !$status_filter): ?>
                <p style="margin-top: 1rem;">No exam results have been recorded yet. Students need to take exams first.</p>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>