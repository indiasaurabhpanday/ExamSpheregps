<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'establishment') {
    header('Location: ../login.php');
    exit;
}

$est_id = $_SESSION['user_id'];
$success = $error = '';

if (isset($_POST['create_exam'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $duration = (int)$_POST['duration'];
    $total_marks = (int)$_POST['total_marks'];
    $passing_marks = (int)$_POST['passing_marks'];
    $status = $_POST['status'];

    $sql = "INSERT INTO exams (title, description, establishment_id, duration, total_marks, passing_marks, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssiiiis", $title, $description, $est_id, $duration, $total_marks, $passing_marks, $status);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Exam created successfully! ID: " . mysqli_insert_id($conn);
    } else {
        $error = "Error creating exam.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Exam - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-plus-circle"></i> Create New Exam</h2>
            
            <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" required maxlength="255">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Duration (minutes) *</label>
                    <input type="number" name="duration" required min="10" max="300">
                </div>
                <div class="form-group">
                    <label>Total Marks *</label>
                    <input type="number" name="total_marks" required min="1" max="500" value="100">
                </div>
                <div class="form-group">
                    <label>Passing Marks *</label>
                    <input type="number" name="passing_marks" required min="1" value="40">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="draft">Draft</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <button type="submit" name="create_exam" class="btn">Create Exam</button>
            </form>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="dashboard.php" class="btn">← Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>

