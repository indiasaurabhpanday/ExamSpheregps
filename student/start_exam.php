<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

if (!isset($_GET['exam_id'])) {
    header('Location: exams.php');
    exit;
}

$exam_id = (int)$_GET['exam_id'];
$student_id = $_SESSION['user_id'];


// ==============================
// VALIDATE EXAM (IMPORTANT)
// ==============================
$sql = "SELECT e.* FROM exams e
        JOIN users u ON e.establishment_id = u.id
        WHERE e.id = ? 
        AND e.status = 'active'
        AND u.status = 'approved'
        AND u.role = 'establishment'";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $exam_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$exam = mysqli_fetch_assoc($result);

if (!$exam) {
    header('Location: exams.php');
    exit;
}


// ==============================
// CHECK IF ALREADY ATTEMPTED
// ==============================
$sql = "SELECT id FROM student_exam_attempts 
        WHERE student_id = ? AND exam_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $student_id, $exam_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    header('Location: exams.php');
    exit;
}


// ==============================
// CREATE ATTEMPT (SAFE INSERT)
// ==============================
$sql = "INSERT INTO student_exam_attempts (student_id, exam_id) 
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $student_id, $exam_id);
mysqli_stmt_execute($stmt);

$attempt_id = mysqli_insert_id($conn);


// ==============================
// FETCH QUESTIONS
// ==============================
$sql = "SELECT * FROM questions WHERE exam_id = ? ORDER BY id";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $exam_id);
mysqli_stmt_execute($stmt);
$questions_result = mysqli_stmt_get_result($stmt);

$questions = [];
while ($q = mysqli_fetch_assoc($questions_result)) {
    $questions[] = $q;
}

if (empty($questions)) {
    die("No questions available for this exam.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exam - ExamSphere</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
    <div class="card">

        <div class="timer" id="timer">
            Time: <span id="time-left"><?php echo $exam['duration'] * 60; ?></span>s
        </div>

        <h2><?php echo htmlspecialchars($exam['title']); ?></h2>

        <form id="exam-form" method="POST" action="submit_exam.php">
            <input type="hidden" name="attempt_id" value="<?php echo $attempt_id; ?>">

            <?php foreach ($questions as $index => $q): ?>
                <div class="question-box">
                    <h4>Q<?php echo $index + 1; ?>. <?php echo htmlspecialchars($q['question_text']); ?></h4>

                    <label>
                        <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="A" required>
                        A. <?php echo htmlspecialchars($q['option_a']); ?>
                    </label><br>

                    <label>
                        <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="B">
                        B. <?php echo htmlspecialchars($q['option_b']); ?>
                    </label><br>

                    <label>
                        <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="C">
                        C. <?php echo htmlspecialchars($q['option_c']); ?>
                    </label><br>

                    <label>
                        <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="D">
                        D. <?php echo htmlspecialchars($q['option_d']); ?>
                    </label><br>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="btn" id="submit-btn" disabled>
                Submit Exam
            </button>
        </form>

        <div style="text-align: center; margin-top: 20px;">
            <a href="exams.php" class="btn">Exit Exam</a>
        </div>

    </div>
</div>

<script>
let timeLeft = <?php echo $exam['duration'] * 60; ?>;
const timerEl = document.getElementById('time-left');
const submitBtn = document.getElementById('submit-btn');

const timer = setInterval(() => {
    timeLeft--;
    timerEl.textContent = timeLeft;

    if (timeLeft <= 0) {
        clearInterval(timer);
        document.getElementById('exam-form').submit();
    } else if (timeLeft <= 60) {
        timerEl.parentElement.style.color = 'red';
    }
}, 1000);

// Enable submit only when all answered
document.querySelectorAll('input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', checkAllAnswered);
});

function checkAllAnswered() {
    const totalQuestions = <?php echo count($questions); ?>;
    const answered = document.querySelectorAll('input[type="radio"]:checked').length;
    submitBtn.disabled = (answered !== totalQuestions);
}

// Prevent back navigation (optional)
history.pushState(null, null, location.href);
window.onpopstate = function () {
    history.go(1);
};
</script>

</body>
</html>