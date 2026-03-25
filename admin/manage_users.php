<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Handle user actions (block/unblock)
if (isset($_GET['action']) && isset($_GET['id']) && $_GET['action'] === 'toggle_status') {
    $id = (int)$_GET['id'];
    $sql = "UPDATE users SET status = CASE WHEN status = 'blocked' THEN 'approved' ELSE 'blocked' END WHERE id = ? AND role != 'admin'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $message = "User status updated!";
}

// Fetch all users (exclude admin for management)
$sql = "SELECT id, username, full_name, email, role, status, created_at FROM users WHERE role != 'admin' ORDER BY role, created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-users-cog"></i> Manage Users</h2>
            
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
                        <th>Role</th>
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
                        <td><span class="badge role-<?php echo $row['role']; ?>"><?php echo ucfirst($row['role']); ?></span></td>
                        <td><span class="badge <?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                        <td><?php echo date('M j, Y', strtotime($row['created_at'])); ?></td>
                        <td class="action-links">
                            <a href="?action=toggle_status&id=<?php echo $row['id']; ?>" 
                               class="btn <?php echo $row['status'] === 'blocked' ? 'btn-success' : 'btn-danger'; ?>" 
                               onclick="return confirm('Toggle status?')">
                                <?php echo $row['status'] === 'blocked' ? 'Unblock' : 'Block'; ?>
                            </a>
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
        .badge.role-student { background: #17a2b8; color: white; }
        .badge.role-establishment { background: #6f42c1; color: white; }
        .action-links .btn { padding: 8px 15px; font-size: 14px; }
    </style>
</body>
</html>

