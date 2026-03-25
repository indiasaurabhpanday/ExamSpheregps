<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'establishment') {
    header('Location: ../login.php');
    exit;
}

$est_id = $_SESSION['user_id'];

// Get results for all own exams or specific exam
$where = "e.establishment_id = ?";
$params = [$est_id];
$types = "i";

if (isset($_GET['exam_id'])) {
    $exam_id = (int)$_GET['exam_id'];
    $where = "e.establishment_id = ? AND e.id = ?";
    $params = [$est_id, $exam_id];
    $types = "ii";
}

$sql = "SELECT e.title, u.full_name as student_name, sea.total_marks_obtained, sea.total_marks, 
               ROUND((sea.total_marks_obtained/sea.total_marks)*100,1) as percentage,
               sea.submitted_at 
        FROM student_exam_attempts sea 
        JOIN exams e ON sea.exam_id = e.id 
        JOIN users u ON sea.student_id = u.id 
        WHERE $where ORDER BY sea.submitted_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Results - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-chart-line"></i> Exam Results</h2>
            
            <a href="dashboard.php" class="btn">← Dashboard</a>
            <a href="manage_exams.php" class="btn">All Exams</a>
            
            <table>
                <thead>
                    <tr>
                        <th>Exam</th>
                        <th>Student</th>
                        <th>Score</th>
                        <th>Percentage</th>
                        <th>Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                        <td><strong><?php echo $row['total_marks_obtained'] . '/' . $row['total_marks']; ?></strong></td>
                        <td><?php echo $row['percentage']; ?>%</td>
                        <td><?php echo date('M j, H:i', strtotime($row['submitted_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <?php if (empty(mysqli_num_rows($result))): ?>
                <div class="alert alert-info">No results yet. Create exams and wait for student attempts!</div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

