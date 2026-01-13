<?php
require_once 'config.php';

if(isset($_SESSION['user_id']) && $_SESSION['user_type'] == 'student') {
    header('Location: student_dashboard.php');
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    $query = "SELECT * FROM users WHERE username = '$username' AND user_type = 'student'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['user_type'] = $user['user_type'];
            header('Location: student_dashboard.php');
            exit();
        } else {
            $error = 'Invalid username or password';
        }
    } else {
        $error = 'Invalid username or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExamPortal - Student Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .footer-section {
            background: white;
            padding: 3rem 2rem;
            border-radius: 10px;
            margin-top: 3rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        /* Wide About Section */
        .footer-about {
            text-align: center;
            padding: 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            color: white;
            margin-bottom: 3rem;
        }
        .footer-about h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: white;
        }
        .footer-about p {
            font-size: 1.1rem;
            line-height: 1.8;
            max-width: 900px;
            margin: 0 auto 1.5rem;
            color: rgba(255,255,255,0.95);
        }
        .footer-about .about-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid rgba(255,255,255,0.2);
        }
        .about-stat {
            text-align: center;
        }
        .about-stat h3 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            color: white;
            font-weight: bold;
        }
        .about-stat p {
            font-size: 1rem;
            color: rgba(255,255,255,0.9);
            margin: 0;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        .footer-column h3 {
            color: #667eea;
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }
        .footer-column ul {
            list-style: none;
            padding: 0;
        }
        .footer-column ul li {
            margin-bottom: 0.75rem;
        }
        .footer-column ul li a {
            color: #666;
            text-decoration: none;
            transition: color 0.3s;
        }
        .footer-column ul li a:hover {
            color: #667eea;
        }
        .footer-column p {
            color: #666;
            line-height: 1.6;
        }
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
            justify-content: center;
        }
        .social-links a {
            width: 40px;
            height: 40px;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            text-decoration: none;
            font-size: 1.2rem;
            transition: all 0.3s;
        }
        .social-links a:hover {
            background: #764ba2;
            transform: translateY(-3px);
        }
        .footer-bottom {
            border-top: 1px solid #ddd;
            padding-top: 2rem;
            text-align: center;
            color: #666;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 2rem 0;
        }
        .feature-item {
            text-align: center;
            padding: 1.5rem;
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .feature-item h4 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        .feature-item p {
            color: #666;
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .footer-about h2 {
                font-size: 1.5rem;
            }
            .footer-about p {
                font-size: 1rem;
            }
            .about-stat h3 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">
            <svg class="logo-icon" fill="#667eea" viewBox="0 0 24 24">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
            ExamPortal
        </a>
        <ul class="nav-links">
            <li><a href="index.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#about">About</a></li>
        </ul>
        <button class="btn-primary" onclick="location.href='index.php'">Login</button>
    </nav>

    <div class="container">
        <div class="header-section">
            <svg class="header-icon" fill="#667eea" viewBox="0 0 24 24">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
            <h1>ExamPortal</h1>
            <p>Secure Online Examination System</p>
        </div>

        <div class="login-container">
            <h2>Student Login</h2>
            
            <div class="tab-container">
                <button class="tab-btn active">👨‍🎓 Student</button>
                <button class="tab-btn" onclick="location.href='admin_login.php'">👨‍💼 Admin</button>
            </div>

            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-icon">👤</span>
                        <input type="text" name="username" placeholder="Username" required>
                    </div>
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <span class="input-icon">🔒</span>
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                </div>

                <div class="remember-forgot">
                    <label>
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="#">Forgot Password?</a>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="register-link">
                👤 New Student? <a href="register.php">Register Here</a> ⭕ 
                <a href="#">Start Practice Exam</a>
            </div>
        </div>

        <!-- Why Choose ExamPortal Section -->
        <div class="header-section" id="features" style="margin-top: 3rem;">
            <h2>Why Choose ExamPortal?</h2>
            <p>The most secure and efficient online examination platform</p>
        </div>

        <div class="features-grid" style="background: white; padding: 2rem; border-radius: 10px;">
            <div class="feature-item">
                <div class="feature-icon">🔒</div>
                <h4>Secure & Safe</h4>
                <p>Advanced encryption and security measures to protect your data</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">⚡</div>
                <h4>Instant Results</h4>
                <p>Get your exam results immediately after submission</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📱</div>
                <h4>Access Anywhere</h4>
                <p>Take exams from any device - desktop, tablet, or mobile</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">✅</div>
                <h4>Auto Grading</h4>
                <p>Accurate automated grading system with detailed feedback</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">⏱️</div>
                <h4>Timed Exams</h4>
                <p>Real-time countdown timer with automatic submission</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">📊</div>
                <h4>Track Progress</h4>
                <p>Monitor your performance with detailed analytics</p>
            </div>
        </div>

        <!-- Enhanced Footer with Wide About Section -->
        <div class="footer-section" id="about">
            <div class="footer-content">
                <!-- Wide About Section -->
                <div class="footer-about">
                    <h2>About ExamPortal</h2>
                    <p>
                        ExamPortal is a cutting-edge online examination platform designed to revolutionize the way educational assessments are conducted. 
                        Built with modern web technologies and following industry best practices, we provide a secure, efficient, and user-friendly 
                        environment for both students and educators.
                    </p>
                    <p>
                        Our mission is to make testing easy, accessible, and fair for everyone. We eliminate the hassles of traditional paper-based 
                        exams while ensuring the highest standards of security and integrity. With features like instant results, automated grading, 
                        and comprehensive analytics, ExamPortal empowers students to focus on learning and helps educators make data-driven decisions.
                    </p>
                    
                    <!-- About Stats -->
                    <div class="about-stats">
                        <div class="about-stat">
                            <h3>6+</h3>
                            <p>Students Registered</p>
                        </div>
                        <div class="about-stat">
                            <h3>5+</h3>
                            <p>Exams Available</p>
                        </div>
                        <div class="about-stat">
                            <h3>5000+</h3>
                            <p>Tests Completed</p>
                        </div>
                        <div class="about-stat">
                            <h3>99.9%</h3>
                            <p>Uptime Guarantee</p>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="social-links">
                        <a href="#" title="Facebook">📘</a>
                        <a href="#" title="Twitter">🐦</a>
                        <a href="#" title="LinkedIn">💼</a>
                        <a href="#" title="Instagram">📷</a>
                        <a href="#" title="YouTube">📺</a>
                    </div>
                </div>

                <!-- Footer Grid -->
                <div class="footer-grid">
                    <!-- Quick Links Column -->
                    <div class="footer-column">
                        <h3>Quick Links</h3>
                        <ul>
                            <li><a href="index.php">🏠 Home</a></li>
                            <li><a href="register.php">📝 Register</a></li>
                            <li><a href="#features">✨ Features</a></li>
                            <li><a href="#about">ℹ️ About Us</a></li>
                            <li><a href="#">📧 Contact</a></li>
                        </ul>
                    </div>

                    <!-- Resources Column -->
                    <div class="footer-column">
                        <h3>Resources</h3>
                        <ul>
                            <li><a href="#">📖 User Guide</a></li>
                            <li><a href="#">❓ FAQs</a></li>
                            <li><a href="#">🎓 Tutorials</a></li>
                            <li><a href="#">💬 Support</a></li>
                            <li><a href="#">📄 Documentation</a></li>
                        </ul>
                    </div>

                    <!-- Exams Column -->
                    <div class="footer-column">
                        <h3>Available Exams</h3>
                        <ul>
                            <li><a href="#">💻 PHP Programming</a></li>
                            <li><a href="#">🤖 Artificial Intelligence</a></li>
                            <li><a href="#">⚙️ C++ Programming</a></li>
                            <li><a href="#">🐍 Python Programming</a></li>
                            <li><a href="#">➕ More Coming Soon</a></li>
                        </ul>
                    </div>

                    <!-- Contact Column -->
                    <div class="footer-column">
                        <h3>Contact Us</h3>
                        <ul>
                            <li>📧 info@examportal.com</li>
                            <li>📞 +917814278945</li>
                            <li>📍 123 Education Street</li>
                            <li>🏙️ Learning City, LC 12345</li>
                            <li>🕒 Mon-Fri: 9 AM - 6 PM</li>
                        </ul>
                    </div>
                </div>

                <!-- Footer Bottom -->
                <div class="footer-bottom">
                    <p>&copy; 2025 ExamPortal. All rights reserved.</p>
                    <p style="margin-top: 0.5rem;">
                        <a href="#" style="color: #667eea; text-decoration: none;">Privacy Policy</a> | 
                        <a href="#" style="color: #667eea; text-decoration: none;">Terms of Service</a> | 
                        <a href="#" style="color: #667eea; text-decoration: none;">Cookie Policy</a>
                    </p>
                    <p style="margin-top: 1rem; font-size: 0.9rem;">
                         Developed by Abhishek
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
