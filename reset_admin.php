<?php
// Save this as: reset_admin.php
require_once 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_password = $_POST['new_password'];
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);
    
    $query = "UPDATE users SET password = '$hashed' WHERE username = 'admin' AND user_type = 'admin'";
    
    if(mysqli_query($conn, $query)) {
        echo "<div style='color: green; padding: 20px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px;'>";
        echo "<h3>✅ Password Updated Successfully!</h3>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>New Password:</strong> " . htmlspecialchars($new_password) . "</p>";
        echo "<p><a href='admin_login.php'>Click here to login</a></p>";
        echo "</div>";
    } else {
        echo "<div style='color: red; padding: 20px;'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Admin Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        h2 {
            color: #667eea;
            text-align: center;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button:hover {
            background: #5568d3;
        }
        .warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔒 Reset Admin Password</h2>
        
        <div class="warning">
            <strong>⚠️ Security Notice:</strong><br>
            Delete this file after resetting the password!
        </div>
        
        <form method="POST">
            <label><strong>Enter New Admin Password:</strong></label>
            <input type="text" name="new_password" placeholder="Enter new password" required minlength="6">
            
            <button type="submit">Reset Password</button>
        </form>
        
        <p style="text-align: center; margin-top: 20px; color: #666;">
            <small>Current admin username: <strong>admin</strong></small>
        </p>
    </div>
</body>
</html>