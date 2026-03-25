<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Handle approve/block
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['action'] === 'approve' ? 'approved' : 'blocked';
    
    $sql = "UPDATE users SET status = ? WHERE id = ? AND role = 'establishment'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);
    
    $message = "Establishment " . $status . " successfully!";
}

// Fetch establishments
$sql = "SELECT id, username, full_name, email, phone, status, created_at FROM users WHERE role = 'establishment' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Establishments - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-user-check"></i> Manage Establishments</h2>
            
            <?php if (isset($message)): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone'] ?: 'N/A'); ?></td>
                        <td>
                            <span class="badge <?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                        <td class="action-links">
                            <?php if ($row['status'] !== 'approved'): ?>
                                <a href="?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-success" onclick="return confirm('Approve?')">Approve</a>
                            <?php endif; ?>
                            <?php if ($row['status'] !== 'blocked'): ?>
                                <a href="?action=block&id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Block?')">Block</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="dashboard.php" class="btn">← Dashboard</a>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>

    <style>
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge.pending { background: #ffc107; color: #212529; }
        .badge.approved { background: #28a745; color: white; }
        .badge.blocked { background: #dc3545; color: white; }
        .action-links .btn { padding: 8px 15px; font-size: 14px; margin-right: 5px; }
    </style>
</body>
</html>

