<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'establishment') {
    header('Location: ../login.php');
    exit;
}

$est_id = $_SESSION['user_id'];
$success = '';

if (isset($_POST['add_question'])) {
    $exam_id = (int)$_POST['exam_id'];
    $question_text = trim($_POST['question_text']);
    $option_a = trim($_POST['option_a']);
    $option_b = trim($_POST['option_b']);
    $option_c = trim($_POST['option_c']);
    $option_d = trim($_POST['option_d']);
    $correct_answer = $_POST['correct_answer'];
    $marks = (int)$_POST['marks'];

    $sql = "INSERT INTO questions (exam_id, question_text, option_a, option_b, option_c, option_d, correct_answer, marks) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issssssi", $exam_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $marks);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Question added successfully!";
    }
}

// Fetch own exams for dropdown
$sql = "SELECT id, title FROM exams WHERE establishment_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $est_id);
mysqli_stmt_execute($stmt);
$exams_result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Questions - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-question-circle"></i> Add Questions</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Select Exam *</label>
                    <select name="exam_id" required>
                        <option value="">Choose Exam</option>
                        <?php while ($exam = mysqli_fetch_assoc($exams_result)): ?>
                            <option value="<?php echo $exam['id']; ?>"><?php echo htmlspecialchars($exam['title']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Question Text *</label>
                    <textarea name="question_text" rows="3" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Option A *</label>
                    <input type="text" name="option_a" required>
                </div>
                <div class="form-group">
                    <label>Option B *</label>
                    <input type="text" name="option_b" required>
                </div>
                <div class="form-group">
                    <label>Option C</label>
                    <input type="text" name="option_c">
                </div>
                <div class="form-group">
                    <label>Option D</label>
                    <input type="text" name="option_d">
                </div>
                
                <div class="form-group">
                    <label>Correct Answer *</label>
                    <select name="correct_answer" required>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Marks</label>
                    <input type="number" name="marks" value="1" min="1" max="10">
                </div>
                
                <button type="submit" name="add_question" class="btn">Add Question</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="dashboard.php" class="btn">← Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>

