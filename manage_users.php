<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'admin') {
    header('Location: admin_login.php');
    exit();
}

$message = '';
$error = '';

// Handle Add User
if(isset($_POST['add_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);
    
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' OR email = '$email'");
    if(mysqli_num_rows($check) > 0) {
        $error = "Username or email already exists!";
    } else {
        $query = "INSERT INTO users (username, password, full_name, email, user_type) 
                  VALUES ('$username', '$password', '$full_name', '$email', '$user_type')";
        if(mysqli_query($conn, $query)) {
            $message = "User added successfully!";
        } else {
            $error = "Failed to add user.";
        }
    }
}

// Handle Delete User
if(isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if($id != $_SESSION['user_id']) { // Prevent self-deletion
        if(mysqli_query($conn, "DELETE FROM users WHERE id = $id")) {
            $message = "User deleted successfully!";
        } else {
            $error = "Failed to delete user.";
        }
    } else {
        $error = "You cannot delete your own account!";
    }
}

// Handle Reset Password
if(isset($_POST['reset_password'])) {
    $user_id = intval($_POST['user_id']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    
    if(mysqli_query($conn, "UPDATE users SET password = '$new_password' WHERE id = $user_id")) {
        $message = "Password reset successfully!";
    } else {
        $error = "Failed to reset password.";
    }
}

// Get all users
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY user_type, full_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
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
        .form-group input, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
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
        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .badge-admin {
            background: #764ba2;
            color: white;
        }
        .badge-student {
            background: #667eea;
            color: white;
        }
        .action-btns {
            display: flex;
            gap: 0.5rem;
        }
        .btn-reset {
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
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 2rem;
            border-radius: 10px;
            max-width: 500px;
        }
        .close {
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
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
            <h1>Manage Users</h1>
            <p>Add, Edit, and Delete User Accounts</p>
        </div>

        <div class="admin-nav">
            <a href="admin_dashboard.php">📊 Dashboard</a>
            <a href="manage_exams.php">📝 Manage Exams</a>
            <a href="manage_questions.php">❓ Manage Questions</a>
            <a href="manage_users.php" class="active">👥 Manage Users</a>
            <a href="view_results.php">📈 View Results</a>
        </div>

        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add New User Form -->
        <div class="form-container">
            <h2>Add New User</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="full_name" required placeholder="Abhi">
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required placeholder="abhi@example.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" name="username" required placeholder="Abhi">
                    </div>
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required placeholder="********">
                    </div>
                </div>
                <div class="form-group">
                    <label>User Type *</label>
                    <select name="user_type" required>
                        <option value="student">Student</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <button type="submit" name="add_user" class="btn-primary">Add User</button>
            </form>
        </div>

        <!-- Existing Users -->
        <h2 style="color: white; margin: 2rem 0 1rem;">All Users</h2>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $user['user_type']; ?>">
                                <?php echo ucfirst($user['user_type']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                            <div class="action-btns">
                                <button class="btn-reset" onclick="showResetModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')">Reset Password</button>
                                <?php if($user['id'] != $_SESSION['user_id']): ?>
                                <button class="btn-delete" onclick="if(confirm('Delete this user?')) location.href='manage_users.php?delete=<?php echo $user['id']; ?>'">Delete</button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Reset Password Modal -->
    <div id="resetModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('resetModal').style.display='none'">&times;</span>
            <h2>Reset Password</h2>
            <form method="POST">
                <input type="hidden" name="user_id" id="reset_user_id">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" id="reset_username" readonly style="background: #f0f0f0;">
                </div>
                <div class="form-group">
                    <label>New Password *</label>
                    <input type="password" name="new_password" required placeholder="Enter new password" minlength="6">
                </div>
                <button type="submit" name="reset_password" class="btn-primary">Reset Password</button>
            </form>
        </div>
    </div>

    <script>
        function showResetModal(userId, username) {
            document.getElementById('reset_user_id').value = userId;
            document.getElementById('reset_username').value = username;
            document.getElementById('resetModal').style.display = 'block';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('resetModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>