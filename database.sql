-- Create Database
CREATE DATABASE IF NOT EXISTS exam_portal;
USE exam_portal;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    user_type ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Exams Table
CREATE TABLE exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_name VARCHAR(100) NOT NULL,
    exam_code VARCHAR(20) UNIQUE NOT NULL,
    duration INT NOT NULL COMMENT 'Duration in minutes',
    total_questions INT NOT NULL,
    passing_marks INT NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Questions Table
CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer ENUM('A', 'B', 'C', 'D') NOT NULL,
    marks INT DEFAULT 1,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);

-- Results Table
CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    exam_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    percentage DECIMAL(5,2) NOT NULL,
    status ENUM('Pass', 'Fail') NOT NULL,
    time_taken INT COMMENT 'Time in seconds',
    taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);

-- Insert Admin User (password: admin123)
INSERT INTO users (username, password, full_name, email, user_type) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', 'admin@examportal.com', 'admin');

-- Insert Sample Student (password: pass123)
INSERT INTO users (username, password, full_name, email, user_type) VALUES
('student1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 'john@example.com', 'student');

-- Insert Exams
INSERT INTO exams (exam_name, exam_code, duration, total_questions, passing_marks, description) VALUES
('PHP Programming Test', 'PHP101', 30, 10, 6, 'Test your knowledge of PHP programming fundamentals'),
('Artificial Intelligence Basics', 'AI101', 25, 10, 6, 'Comprehensive test on AI concepts and applications'),
('C++ Programming', 'CPP101', 30, 10, 6, 'Advanced C++ programming concepts'),
('Python Programming', 'PY101', 30, 10, 6, 'Python fundamentals and advanced topics');

-- PHP Questions
INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES
(1, 'What does PHP stand for?', 'Personal Home Page', 'PHP: Hypertext Preprocessor', 'Private Home Page', 'Public Hypertext Processor', 'B'),
(1, 'Which symbol is used to access a property of an object in PHP?', '->', '=>', '::', '.', 'A'),
(1, 'Which function is used to include a file in PHP?', 'import()', 'include()', 'require()', 'Both B and C', 'D'),
(1, 'What is the correct way to create a function in PHP?', 'function myFunction()', 'create myFunction()', 'def myFunction()', 'new function myFunction()', 'A'),
(1, 'Which superglobal variable holds information about headers, paths, and script locations?', '$_GET', '$_POST', '$_SERVER', '$_REQUEST', 'C'),
(1, 'How do you write a single-line comment in PHP?', '/* comment */', '// comment', '# comment', 'Both B and C', 'D'),
(1, 'Which operator is used to concatenate strings in PHP?', '+', '&', '.', ',', 'C'),
(1, 'What is the correct way to end a PHP statement?', '.', ';', ':', 'end', 'B'),
(1, 'Which function is used to connect to a MySQL database in PHP?', 'mysql_connect()', 'mysqli_connect()', 'db_connect()', 'connect_db()', 'B'),
(1, 'What does the isset() function do?', 'Checks if variable exists', 'Sets a variable', 'Unsets a variable', 'Checks if variable is empty', 'A');

-- AI Questions
INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES
(2, 'What does AI stand for?', 'Automated Intelligence', 'Artificial Intelligence', 'Advanced Integration', 'Algorithmic Implementation', 'B'),
(2, 'Which of the following is a subset of AI?', 'Machine Learning', 'Cloud Computing', 'Web Development', 'Database Management', 'A'),
(2, 'What is a neural network inspired by?', 'Computer circuits', 'Human brain', 'Quantum mechanics', 'Mathematical equations', 'B'),
(2, 'Which type of learning uses labeled data?', 'Unsupervised Learning', 'Reinforcement Learning', 'Supervised Learning', 'Transfer Learning', 'C'),
(2, 'What is NLP in AI?', 'Natural Language Processing', 'Neural Learning Protocol', 'Network Layer Processing', 'Numerical Logic Programming', 'A'),
(2, 'Which algorithm is commonly used for classification?', 'Linear Regression', 'Decision Trees', 'K-Means', 'PCA', 'B'),
(2, 'What is the Turing Test used for?', 'Testing computer speed', 'Testing machine intelligence', 'Testing network bandwidth', 'Testing database queries', 'B'),
(2, 'What is overfitting in machine learning?', 'Model performs well on training data but poorly on test data', 'Model performs poorly on all data', 'Model trains too quickly', 'Model uses too many features', 'A'),
(2, 'Which is an example of reinforcement learning?', 'Image classification', 'Game playing AI', 'Email spam detection', 'Customer segmentation', 'B'),
(2, 'What is deep learning?', 'Learning at great depths', 'Neural networks with multiple layers', 'Basic machine learning', 'Statistical analysis', 'B');

-- C++ Questions
INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES
(3, 'What is the correct syntax to output "Hello World" in C++?', 'print("Hello World");', 'cout << "Hello World";', 'Console.WriteLine("Hello World");', 'echo "Hello World";', 'B'),
(3, 'Which header file is required for input/output operations?', '#include <stdio.h>', '#include <iostream>', '#include <conio.h>', '#include <stdlib.h>', 'B'),
(3, 'What is the size of int data type in C++ (typically)?', '2 bytes', '4 bytes', '8 bytes', '1 byte', 'B'),
(3, 'Which operator is used to access members of a class?', '->', '.', '::', 'Both A and B', 'D'),
(3, 'What is a constructor in C++?', 'A function that destroys objects', 'A function that initializes objects', 'A special variable', 'A data type', 'B'),
(3, 'Which keyword is used for inheritance in C++?', 'inherits', 'extends', 'public', 'implements', 'C'),
(3, 'What is polymorphism?', 'Having multiple forms', 'Having one form', 'Data hiding', 'Code reusability', 'A'),
(3, 'Which loop is guaranteed to execute at least once?', 'for loop', 'while loop', 'do-while loop', 'None', 'C'),
(3, 'What is the correct way to declare a pointer?', 'int ptr*;', 'int *ptr;', 'ptr int*;', '*int ptr;', 'B'),
(3, 'What does STL stand for?', 'Standard Template Library', 'System Type Library', 'Static Template Language', 'Simple Text Library', 'A');

-- Python Questions
INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer) VALUES
(4, 'Which keyword is used to define a function in Python?', 'function', 'def', 'func', 'define', 'B'),
(4, 'What is the correct file extension for Python files?', '.python', '.py', '.pt', '.pyt', 'B'),
(4, 'Which of the following is a mutable data type?', 'Tuple', 'String', 'List', 'Integer', 'C'),
(4, 'How do you create a comment in Python?', '// comment', '/* comment */', '# comment', '<!-- comment -->', 'C'),
(4, 'What does PIP stand for?', 'Python Installer Package', 'Pip Installs Packages', 'Python Integration Program', 'Package Installation Python', 'B'),
(4, 'Which method is used to add an element at the end of a list?', 'add()', 'append()', 'insert()', 'push()', 'B'),
(4, 'What is the output of: print(type([]))?', '<class "array">', '<class "list">', '<class "tuple">', '<class "dict">', 'B'),
(4, 'Which operator is used for exponentiation?', '^', '**', 'exp', 'pow', 'B'),
(4, 'What is a lambda function?', 'A named function', 'An anonymous function', 'A class method', 'A built-in function', 'B'),