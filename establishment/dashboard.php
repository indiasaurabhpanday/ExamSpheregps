<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'establishment') {
    header('Location: ../login.php');
    exit;
}

$est_id = $_SESSION['user_id'];

// Count establishment stats
$total_exams = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM exams WHERE establishment_id = $est_id"))[0];
$total_questions = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM questions q JOIN exams e ON q.exam_id = e.id WHERE e.establishment_id = $est_id"))[0];
$total_attempts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM student_exam_attempts sea JOIN exams e ON sea.exam_id = e.id WHERE e.establishment_id = $est_id"))[0];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Establishment Dashboard - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-school"></i> Establishment Dashboard</h2>
            <p>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</p>
            
            <div class="dashboard-grid">
                <div class="dashboard-item">
                    <i class="fas fa-file-alt" style="font-size: 3em; color: #3498db;"></i>
                    <h3><?php echo $total_exams; ?></h3>
                    <p>Your Exams</p>
                </div>
                <div class="dashboard-item">
                    <i class="fas fa-question-circle" style="font-size: 3em; color: #2ecc71;"></i>
                    <h3><?php echo $total_questions; ?></h3>
                    <p>Total Questions</p>
                </div>
                <div class="dashboard-item">
                    <i class="fas fa-list-check" style="font-size: 3em; color: #e74c3c;"></i>
                    <h3><?php echo $total_attempts; ?></h3>
                    <p>Exam Attempts</p>
                </div>
            </div>

            <div class="dashboard-grid">
                <a href="create_exam.php" class="dashboard-item">
                    <i class="fas fa-plus-circle" style="font-size: 2em; color: #27ae60;"></i>
                    <h3>Create Exam</h3>
                    <p>New exam setup</p>
                </a>
                <a href="manage_exams.php" class="dashboard-item">
                    <i class="fas fa-edit" style="font-size: 2em; color: #f39c12;"></i>
                    <h3>Manage Exams</h3>
                    <p>Edit & View</p>
                </a>
                <a href="add_questions.php" class="dashboard-item">
                    <i class="fas fa-question" style="font-size: 2em; color: #9b59b6;"></i>
                    <h3>Add Questions</h3>
                    <p>To existing exams</p>
                </a>
                <a href="view_results.php" class="dashboard-item">
                    <i class="fas fa-chart-line" style="font-size: 2em; color: #e67e22;"></i>
                    <h3>View Results</h3>
                    <p>Student performance</p>
                </a>
            </div>
            
            <div style="text-align: center;">
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>

