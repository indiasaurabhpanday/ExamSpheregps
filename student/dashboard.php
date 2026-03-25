<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];

// Count student stats
$exam_attempts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM student_exam_attempts WHERE student_id = $student_id"))[0];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-user-graduate"></i> Student Dashboard</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
            
            <div class="dashboard-grid">
                <div class="dashboard-item">
                    <i class="fas fa-list-check" style="font-size: 3em; color: #3498db;"></i>
                    <h3><?php echo $exam_attempts; ?></h3>
                    <p>Attempts</p>
                </div>
            </div>

            <div class="dashboard-grid">
                <a href="exams.php" class="dashboard-item">
                    <i class="fas fa-clipboard-list" style="font-size: 2em; color: #27ae60;"></i>
                    <h3>Available Exams</h3>
                    <p>Start new exam</p>
                </a>
                <a href="results.php" class="dashboard-item">
                    <i class="fas fa-trophy" style="font-size: 2em; color: #f39c12;"></i>
                    <h3>My Results</h3>
                    <p>View past scores</p>
                </a>
            </div>
            
            <div style="text-align: center;">
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>

