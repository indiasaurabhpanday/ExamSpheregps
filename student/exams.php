<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];

// Fetch active exams (only from approved establishments)
$sql = "SELECT e.*, u.full_name as est_name, 
        CASE WHEN sea.student_id IS NULL THEN 0 ELSE 1 END as attempted 
        FROM exams e 
        JOIN users u ON e.establishment_id = u.id 
        LEFT JOIN student_exam_attempts sea ON e.id = sea.exam_id AND sea.student_id = ?
        WHERE e.status = 'active' AND u.status = 'approved' AND u.role = 'establishment'
        ORDER BY e.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Available Exams - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-clipboard-list"></i> Available Exams</h2>
            
            <div>
                <?php while ($exam = mysqli_fetch_assoc($result)): ?>
                    <div class="exam-card">
                        <h3><?php echo htmlspecialchars($exam['title']); ?></h3>
                        <p><strong>By:</strong> <?php echo htmlspecialchars($exam['est_name']); ?></p>
                        <p><strong>Duration:</strong> <?php echo $exam['duration']; ?> minutes | 
                           <strong>Marks:</strong> <?php echo $exam['total_marks']; ?></p>
                        <?php if ($exam['attempted']): ?>
                            <span class="alert alert-info" style="display:inline-block; padding:10px;">Already Attempted</span>
                        <?php else: ?>
                            <a href="start_exam.php?exam_id=<?php echo $exam['id']; ?>" class="btn">
                                <i class="fas fa-play"></i> Start Exam
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
                
                <?php if (mysqli_num_rows($result) == 0): ?>
                    <div class="alert alert-info">No active exams available. Contact your establishment!</div>
                <?php endif; ?>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="dashboard.php" class="btn">← Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>

