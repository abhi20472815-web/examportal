<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: admin_login.php');
    exit();
}

$message = '';
$error = '';

// Handle Add Exam
if(isset($_POST['add_exam'])) {
    $exam_name = mysqli_real_escape_string($conn, $_POST['exam_name']);
    $exam_code = mysqli_real_escape_string($conn, $_POST['exam_code']);
    $duration = intval($_POST['duration']);
    $total_questions = intval($_POST['total_questions']);
    $passing_marks = intval($_POST['passing_marks']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $check = mysqli_query($conn, "SELECT * FROM exams WHERE exam_code = '$exam_code'");
    if(mysqli_num_rows($check) > 0) {
        $error = "Exam code already exists!";
    } else {
        $query = "INSERT INTO exams (exam_name, exam_code, duration, total_questions, passing_marks, description) 
                  VALUES ('$exam_name', '$exam_code', $duration, $total_questions, $passing_marks, '$description')";
        if(mysqli_query($conn, $query)) {
            $message = "Exam added successfully!";
        } else {
            $error = "Failed to add exam.";
        }
    }
}

// Handle Delete Exam
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if(mysqli_query($conn, "DELETE FROM exams WHERE id = $id")) {
        $message = "Exam deleted successfully!";
    } else {
        $error = "Failed to delete exam.";
    }
}

// Handle Update Exam
if(isset($_POST['update_exam'])) {
    $id = intval($_POST['exam_id']);
    $exam_name = mysqli_real_escape_string($conn, $_POST['exam_name']);
    $exam_code = mysqli_real_escape_string($conn, $_POST['exam_code']);
    $duration = intval($_POST['duration']);
    $total_questions = intval($_POST['total_questions']);
    $passing_marks = intval($_POST['passing_marks']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    
    $query = "UPDATE exams SET exam_name = '$exam_name', exam_code = '$exam_code', 
              duration = $duration, total_questions = $total_questions, 
              passing_marks = $passing_marks, description = '$description' 
              WHERE id = $id";
    if(mysqli_query($conn, $query)) {
        $message = "Exam updated successfully!";
    } else {
        $error = "Failed to update exam.";
    }
}

// Get all exams
$exams = mysqli_query($conn, "SELECT e.*, COUNT(q.id) as question_count FROM exams e LEFT JOIN questions q ON e.id = q.exam_id GROUP BY e.id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Exams - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: #333;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .action-btns {
            display: flex;
            gap: 0.5rem;
        }
        .btn-edit {
            background: #ffc107;
            color: #000;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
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
            <h1>Manage Exams</h1>
            <p>Add, Edit, and Delete Exams</p>
        </div>

        <div class="admin-nav">
            <a href="admin_dashboard.php">📊 Dashboard</a>
            <a href="manage_exams.php" class="active">📝 Manage Exams</a>
            <a href="manage_questions.php">❓ Manage Questions</a>
            <a href="manage_users.php">👥 Manage Users</a>
            <a href="view_results.php">📈 View Results</a>
        </div>

        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add New Exam Form -->
        <div class="form-container">
            <h2>Add New Exam</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Exam Name *</label>
                        <input type="text" name="exam_name" required placeholder="e.g., Java Programming">
                    </div>
                    <div class="form-group">
                        <label>Exam Code *</label>
                        <input type="text" name="exam_code" required placeholder="e.g., JAVA101">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Duration (minutes) *</label>
                        <input type="number" name="duration" required min="1" placeholder="30">
                    </div>
                    <div class="form-group">
                        <label>Total Questions *</label>
                        <input type="number" name="total_questions" required min="1" placeholder="10">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Passing Marks *</label>
                        <input type="number" name="passing_marks" required min="1" placeholder="6">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description" placeholder="Brief exam description">
                    </div>
                </div>
                <button type="submit" name="add_exam" class="btn-primary">Add Exam</button>
            </form>
        </div>

        <!-- Existing Exams -->
        <h2 style="color: white; margin: 2rem 0 1rem;">Existing Exams</h2>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Exam Name</th>
                        <th>Code</th>
                        <th>Duration</th>
                        <th>Questions</th>
                        <th>Passing Marks</th>
                        <th>Total Qs</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($exam = mysqli_fetch_assoc($exams)): ?>
                    <tr>
                        <td><?php echo $exam['id']; ?></td>
                        <td><?php echo htmlspecialchars($exam['exam_name']); ?></td>
                        <td><?php echo htmlspecialchars($exam['exam_code']); ?></td>
                        <td><?php echo $exam['duration']; ?> mins</td>
                        <td><?php echo $exam['question_count']; ?></td>
                        <td><?php echo $exam['passing_marks']; ?></td>
                        <td><?php echo $exam['total_questions']; ?></td>
                        <td>
                            <div class="action-btns">
                                <button class="btn-edit" onclick="editExam(<?php echo $exam['id']; ?>)">Edit</button>
                                <button class="btn-delete" onclick="if(confirm('Delete this exam?')) location.href='manage_exams.php?delete=<?php echo $exam['id']; ?>'">Delete</button>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function editExam(id) {
            // Redirect to edit page or show modal
            alert('Edit functionality: Create edit form modal or separate page');
        }
    </script>
</body>
</html>