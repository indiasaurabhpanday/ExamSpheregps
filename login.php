<?php
require_once 'config.php';
// session_start();

$error = '';
$success = '';

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT id, username, full_name, email, password, role, status 
            FROM users 
            WHERE email = ? OR username = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email, $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {

        // ✅ First verify password
        if (!password_verify($password, $user['password'])) {
            $error = "Invalid password.";
        } 
        
        // ✅ Then check account status
        else {

            if ($user['status'] === 'pending') {
                $error = "⏳ Your account is pending admin approval.";
            } 
            elseif ($user['status'] === 'blocked') {
                $error = "🚫 Your account has been blocked by admin.";
            } 
            else {

                // ✅ Login allowed
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];

                // Role-based redirect
                if ($user['role'] === 'admin') {
                    header('Location: admin/dashboard.php');
                } 
                elseif ($user['role'] === 'establishment') {
                    header('Location: establishment/dashboard.php');
                } 
                else {
                    header('Location: student/dashboard.php');
                }
                exit;
            }
        }

    } else {
        $error = "Invalid email or username.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ExamSphere</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2><i class="fas fa-sign-in-alt"></i> Login to ExamSphere</h2>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Email / Username</label>
                    <input type="text" name="email" required
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required>
                </div>

                <button type="submit" name="login" class="btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <a href="index.php" class="btn">Back to Home</a>
                <a href="register.php" class="btn">Register</a>
            </div>
        </div>
    </div>
</body>
</html>