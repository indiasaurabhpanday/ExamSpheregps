CREATE DATABASE examsphere;
USE examsphere;

-- ==============================
-- USERS TABLE
-- ==============================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'establishment', 'admin') NOT NULL,
    establishment_id INT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    status ENUM('pending', 'approved', 'blocked') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_user_est
    FOREIGN KEY (establishment_id)
    REFERENCES users(id)
    ON DELETE SET NULL
);

-- ==============================
-- EXAMS TABLE
-- ==============================
CREATE TABLE exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    establishment_id INT NOT NULL,
    duration INT,
    total_marks INT DEFAULT 100,
    passing_marks INT DEFAULT 40,
    status ENUM('active', 'inactive', 'draft') DEFAULT 'draft',
    start_date DATETIME,
    end_date DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_exam_est
    FOREIGN KEY (establishment_id)
    REFERENCES users(id)
    ON DELETE CASCADE
);

-- ==============================
-- QUESTIONS TABLE
-- ==============================
CREATE TABLE questions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255),
    option_b VARCHAR(255),
    option_c VARCHAR(255),
    option_d VARCHAR(255),
    correct_answer VARCHAR(10) NOT NULL,
    marks INT DEFAULT 1,

    FOREIGN KEY (exam_id)
    REFERENCES exams(id)
    ON DELETE CASCADE
);

-- ==============================
-- STUDENT EXAM ATTEMPTS
-- ==============================
CREATE TABLE student_exam_attempts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    exam_id INT NOT NULL,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    submitted_at TIMESTAMP NULL,
    total_marks_obtained INT DEFAULT 0,
    total_marks INT DEFAULT 0,
    status ENUM('started', 'submitted', 'completed') DEFAULT 'started',
    attempt_number INT DEFAULT 1,

    CONSTRAINT fk_attempt_student
    FOREIGN KEY (student_id)
    REFERENCES users(id)
    ON DELETE CASCADE,

    CONSTRAINT fk_attempt_exam
    FOREIGN KEY (exam_id)
    REFERENCES exams(id)
    ON DELETE CASCADE,

    UNIQUE KEY unique_attempt (student_id, exam_id)
);

-- 🔥 IMPORTANT INDEXES (fix performance + bug)
CREATE INDEX idx_exam_student 
ON student_exam_attempts (exam_id, student_id);

CREATE INDEX idx_student_exam 
ON student_exam_attempts (student_id, exam_id);

-- ==============================
-- STUDENT ANSWERS
-- ==============================
CREATE TABLE student_answers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    attempt_id INT NOT NULL,
    question_id INT NOT NULL,
    student_answer VARCHAR(10),
    marks_obtained INT DEFAULT 0,

    FOREIGN KEY (attempt_id)
    REFERENCES student_exam_attempts(id)
    ON DELETE CASCADE,

    FOREIGN KEY (question_id)
    REFERENCES questions(id),

    -- 🔥 Prevent duplicate answers per question
    UNIQUE KEY unique_answer (attempt_id, question_id)
);

-- ==============================
-- DEFAULT ADMIN USER
-- ==============================
INSERT INTO users (username, email, password, role, status, full_name) 
VALUES (
    'admin',
    'admin@examsphere.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    'approved',
    'System Admin'
);