<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];

if (isset($_SESSION['last_result'])) {
    $result = $_SESSION['last_result'];
    unset($_SESSION['last_result']);
} else {
    // Past results
    $sql = "SELECT sea.total_marks_obtained, sea.total_marks, e.title, sea.submitted_at FROM student_exam_attempts sea 
            JOIN exams e ON sea.exam_id = e.id WHERE sea.student_id = ? ORDER BY sea.submitted_at DESC LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $student_id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    $result = ['score' => $row['total_marks_obtained'], 'total' => $row['total_marks']];
}

$percentage = $result['total'] > 0 ? round(($result['score'] / $result['total']) * 100) : 0;
$pass_status = $percentage >= 40 ? 'Pass' : 'Fail'; // Default passing 40%
?>
<!DOCTYPE html>
<html>
<head>
    <title>Result - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card" style="text-align: center;">
            <h2><i class="fas fa-trophy"></i> Exam Result</h2>
            
            <div class="result-box">
                <h1><?php echo $result['score']; ?> / <?php echo $result['total']; ?></h1>
                <h3><?php echo $percentage; ?>% - <span style="color: <?php echo $percentage >= 40 ? '#27ae60' : '#e74c3c'; ?>;"><?php echo $pass_status; ?></span></h3>
                <p>Great job! Keep learning.</p>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="dashboard.php" class="btn">Dashboard</a>
                <a href="exams.php" class="btn">New Exam</a>
            </div>
        </div>
    </div>
</body>
</html>

