<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'establishment') {
    header('Location: ../login.php');
    exit;
}

$est_id = $_SESSION['user_id'];

// Handle exam actions
if (isset($_POST['delete_exam'])) {
    $exam_id = (int)$_POST['exam_id'];
    $sql = "DELETE FROM exams WHERE id = ? AND establishment_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $exam_id, $est_id);
    mysqli_stmt_execute($stmt);
    $success = "Exam deleted!";
}

// Fetch own exams with question count
$sql = "SELECT e.*, COUNT(q.id) as question_count FROM exams e 
        LEFT JOIN questions q ON e.id = q.exam_id 
        WHERE e.establishment_id = ? GROUP BY e.id ORDER BY e.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $est_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Exams - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-edit"></i> Manage Exams</h2>
            
            <?php if (isset($success)): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
            
            <a href="create_exam.php" class="btn"><i class="fas fa-plus"></i> Create New Exam</a>
            
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Duration</th>
                        <th>Questions</th>
                        <th>Marks</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($exam = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($exam['title']); ?></td>
                        <td><span class="badge <?php echo $exam['status']; ?>"><?php echo ucfirst($exam['status']); ?></span></td>
                        <td><?php echo $exam['duration']; ?> min</td>
                        <td><?php echo $exam['question_count']; ?></td>
                        <td><?php echo $exam['total_marks']; ?></td>
                        <td><?php echo date('M j', strtotime($exam['created_at'])); ?></td>
                        <td>
                            <a href="add_questions.php?exam_id=<?php echo $exam['id']; ?>" class="btn" style="padding: 5px 10px;">Questions</a>
                            <a href="view_results.php?exam_id=<?php echo $exam['id']; ?>" class="btn" style="padding: 5px 10px;">Results</a>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="exam_id" value="<?php echo $exam['id']; ?>">
                                <button type="submit" name="delete_exam" class="btn btn-danger" onclick="return confirm('Delete exam? Questions will be lost!')" style="padding: 5px 10px;">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="dashboard.php" class="btn">← Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>

