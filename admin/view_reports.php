<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Fetch stats
$total_exams = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM exams"))[0];
$total_attempts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM student_exam_attempts"))[0];

// Recent results
$sql = "SELECT u.full_name, u.role, e.title, sea.total_marks_obtained, sea.total_marks, sea.submitted_at 
        FROM student_exam_attempts sea 
        JOIN users u ON sea.student_id = u.id 
        JOIN exams e ON sea.exam_id = e.id 
        ORDER BY sea.submitted_at DESC LIMIT 10";
$results = mysqli_query($conn, $sql);

// All exams list
$exams_sql = "SELECT e.title, u.full_name as est_name, e.total_marks, e.passing_marks, COUNT(sea.id) as attempts 
              FROM exams e 
              LEFT JOIN users u ON e.establishment_id = u.id 
              LEFT JOIN student_exam_attempts sea ON e.id = sea.exam_id 
              GROUP BY e.id ORDER BY e.created_at DESC";
$exams = mysqli_query($conn, $exams_sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reports - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-chart-bar"></i> System Reports</h2>
            
            <div class="dashboard-grid">
                <div class="dashboard-item">
                    <i class="fas fa-file-alt"></i>
                    <h3><?php echo $total_exams; ?></h3>
                    <p>Total Exams</p>
                </div>
                <div class="dashboard-item">
                    <i class="fas fa-list-check"></i>
                    <h3><?php echo $total_attempts; ?></h3>
                    <p>Exam Attempts</p>
                </div>
            </div>

            <h3>Recent Results</h3>
            <table>
                <tr><th>Student</th><th>Exam</th><th>Score</th><th>Date</th></tr>
                <?php while ($row = mysqli_fetch_assoc($results)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo $row['total_marks_obtained'] . '/' . $row['total_marks']; ?></td>
                    <td><?php echo date('M j, H:i', strtotime($row['submitted_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </table>

            <h3>All Exams Overview</h3>
            <table>
                <tr><th>Exam</th><th>Establishment</th><th>Marks</th><th>Attempts</th></tr>
                <?php while ($row = mysqli_fetch_assoc($exams)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['est_name']); ?></td>
                    <td><?php echo $row['total_marks']; ?> (Pass: <?php echo $row['passing_marks']; ?>)</td>
                    <td><?php echo $row['attempts']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="dashboard.php" class="btn">← Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>

