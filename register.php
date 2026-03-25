<?php
require_once 'config.php';

$success = $error = '';

if (isset($_POST['register'])) {

    // Sanitize inputs
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password_raw = $_POST['password'];
    $role = $_POST['role'];
    $phone = trim($_POST['phone'] ?? '');

    // Validate role
    $allowed_roles = ['student', 'establishment'];
    if (!in_array($role, $allowed_roles)) {
        $error = "Invalid role selected.";
    }

    // Validate password length
    elseif (strlen($password_raw) < 6) {
        $error = "Password must be at least 6 characters.";
    }

    else {

        // Check duplicate email or username
        $check_sql = "SELECT id FROM users WHERE email = ? OR username = ?";
        $check_stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($check_stmt, "ss", $email, $username);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
            $error = "Email or Username already exists!";
        } else {

            // Hash password
            $password = password_hash($password_raw, PASSWORD_DEFAULT);

            // Establishment ID (only for students)
            $establishment_id = ($role === 'student' && !empty($_POST['establishment_id']))
                ? (int)$_POST['establishment_id']
                : NULL;

            // Status logic
            $status = ($role === 'establishment') ? 'pending' : 'approved';

            // Insert user
            $sql = "INSERT INTO users 
                (username, email, password, full_name, phone, role, establishment_id, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            if (!$stmt) {
                $error = "Prepare failed: " . mysqli_error($conn);
            } else {

                // ✅ FIXED bind_param types
                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssssis",
                    $username,
                    $email,
                    $password,
                    $full_name,
                    $phone,
                    $role,
                    $establishment_id,
                    $status
                );

                if (mysqli_stmt_execute($stmt)) {
                    $success = "Registration successful! " .
                        ($role === 'establishment'
                            ? 'Awaiting admin approval.'
                            : 'Please login.');
                } else {
                    $error = "Insert failed: " . mysqli_error($conn);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ExamSphere</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="card">
        <h2><i class="fas fa-user-plus"></i> Register</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Phone</label>
                <input type="tel" name="phone">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="6">
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" id="role" required onchange="toggleEstField()">
                    <option value="">Select Role</option>
                    <option value="student">Student</option>
                    <option value="establishment">Establishment</option>
                </select>
            </div>

            <div class="form-group" id="est_field" style="display:none;">
                <label>Select Establishment (for Students)</label>
                <select name="establishment_id">
                    <option value="">Any Establishment</option>
                    <?php
                    $est_sql = "SELECT id, full_name FROM users 
                                WHERE role='establishment' AND status='approved'";
                    $est_res = mysqli_query($conn, $est_sql);

                    while ($est = mysqli_fetch_assoc($est_res)) {
                        echo "<option value='{$est['id']}'>" . htmlspecialchars($est['full_name']) . "</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" name="register" class="btn">
                <i class="fas fa-user-plus"></i> Register
            </button>
        </form>

        <div style="text-align: center; margin-top: 20px;">
            <a href="login.php" class="btn">Login</a>
            <a href="index.php" class="btn">Home</a>
        </div>
    </div>
</div>

<script>
function toggleEstField() {
    const role = document.getElementById('role').value;
    document.getElementById('est_field').style.display =
        (role === 'student') ? 'block' : 'none';
}
</script>

</body>
</html>