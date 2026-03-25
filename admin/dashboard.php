<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Stats
$total_users = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$total_students = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='student'"))[0];
$total_est = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='establishment'"))[0];
$total_exams = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM exams"))[0];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-crown"></i> Admin Dashboard</h2>
            
            <div class="dashboard-grid">
                <div class="dashboard-item">
                    <i class="fas fa-users" style="font-size: 3em; color: #3498db;"></i>
                    <h3><?php echo $total_users; ?></h3>
                    <p>Total Users</p>
                </div>
                <div class="dashboard-item">
                    <i class="fas fa-user-graduate" style="font-size: 3em; color: #2ecc71;"></i>
                    <h3><?php echo $total_students; ?></h3>
                    <p>Students</p>
                </div>
                <div class="dashboard-item">
                    <i class="fas fa-school" style="font-size: 3em; color: #e74c3c;"></i>
                    <h3><?php echo $total_est; ?></h3>
                    <p>Establishments</p>
                </div>
                <div class="dashboard-item">
                    <i class="fas fa-file-alt" style="font-size: 3em; color: #f39c12;"></i>
                    <h3><?php echo $total_exams; ?></h3>
                    <p>Exams</p>
                </div>
            </div>

            <div class="dashboard-grid">
                <a href="manage_establishments.php" class="dashboard-item">
                    <i class="fas fa-user-check" style="font-size: 2em;"></i>
                    <h3>Manage Establishments</h3>
                    <p>Approve / Block</p>
                </a>
                <a href="manage_users.php" class="dashboard-item">
                    <i class="fas fa-users-cog" style="font-size: 2em;"></i>
                    <h3>Manage Users</h3>
                    <p>Students & Est</p>
                </a>
                <a href="view_reports.php" class="dashboard-item">
                    <i class="fas fa-chart-bar" style="font-size: 2em;"></i>
                    <h3>Reports</h3>
                    <p>Exams & Results</p>
                </a>
            </div>
            
            <div style="text-align: center;">
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>

