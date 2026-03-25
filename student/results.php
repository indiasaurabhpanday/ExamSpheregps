<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];

$sql = "SELECT e.title, sea.total_marks_obtained, sea.total_marks, 
        ROUND((sea.total_marks_obtained/sea.total_marks)*100,1) as percentage,
        sea.submitted_at 
        FROM student_exam_attempts sea JOIN exams e ON sea.exam_id = e.id 
        WHERE sea.student_id = ? ORDER BY sea.submitted_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Results - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-trophy"></i> My Results</h2>
            
            <table>
                <thead>
                    <tr>
                        <th>Exam</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo $row['total_marks_obtained'] . '/' . $row['total_marks']; ?></td>
                        <td><strong><?php echo $row['percentage']; ?>%</strong></td>
                        <td><?php echo date('M j, Y H:i', strtotime($row['submitted_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <?php if (mysqli_num_rows($result) == 0): ?>
                <div class="alert alert-info">No results yet. Attempt some exams!</div>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="dashboard.php" class="btn">Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>

