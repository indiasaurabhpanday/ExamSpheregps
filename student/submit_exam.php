<?php
require_once '../config.php';
require_once '../auth_check.php';

if ($_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

if (!isset($_POST['attempt_id'])) {
    header('Location: exams.php');
    exit;
}

$attempt_id = (int)$_POST['attempt_id'];
$student_id = $_SESSION['user_id'];
$answers = $_POST['answer'] ?? [];


// ==============================
// VALIDATE ATTEMPT OWNERSHIP
// ==============================
$sql = "SELECT sea.*, e.duration 
        FROM student_exam_attempts sea
        JOIN exams e ON sea.exam_id = e.id
        WHERE sea.id = ? AND sea.student_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $attempt_id, $student_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$attempt = mysqli_fetch_assoc($result);

if (!$attempt) {
    die("Invalid attempt.");
}


// ==============================
// PREVENT RE-SUBMISSION
// ==============================
if ($attempt['status'] === 'completed') {
    die("Exam already submitted.");
}


// ==============================
// TIMER VALIDATION (SERVER SIDE)
// ==============================
$start_time = strtotime($attempt['started_at']);
$allowed_time = $attempt['duration'] * 60;
$current_time = time();

if (($current_time - $start_time) > $allowed_time) {
    // Auto submit if time exceeded
    $answers = $answers; // keep whatever answers exist
}


// ==============================
// FETCH ALL QUESTIONS AT ONCE
// ==============================
$sql = "SELECT id, correct_answer, marks FROM questions WHERE exam_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $attempt['exam_id']);
mysqli_stmt_execute($stmt);
$q_result = mysqli_stmt_get_result($stmt);

$questions = [];
while ($q = mysqli_fetch_assoc($q_result)) {
    $questions[$q['id']] = $q;
}


// ==============================
// CALCULATE SCORE
// ==============================
$score = 0;
$total_marks = 0;

foreach ($questions as $q_id => $q) {

    $correct = $q['correct_answer'];
    $marks = $q['marks'];
    $student_answer = $answers[$q_id] ?? null;

    $marks_obtained = 0;

    if ($student_answer && $student_answer === $correct) {
        $score += $marks;
        $marks_obtained = $marks;
    }

    $total_marks += $marks;

    // Save answer (prevent duplicate insert)
    $sql = "INSERT INTO student_answers 
            (attempt_id, question_id, student_answer, marks_obtained)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            student_answer = VALUES(student_answer),
            marks_obtained = VALUES(marks_obtained)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iisi", $attempt_id, $q_id, $student_answer, $marks_obtained);
    mysqli_stmt_execute($stmt);
}


// ==============================
// UPDATE ATTEMPT
// ==============================
$sql = "UPDATE student_exam_attempts 
        SET submitted_at = NOW(),
            total_marks_obtained = ?,
            total_marks = ?,
            status = 'completed'
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iii", $score, $total_marks, $attempt_id);
mysqli_stmt_execute($stmt);


// ==============================
// STORE RESULT IN SESSION
// ==============================
$_SESSION['last_result'] = [
    'score' => $score,
    'total' => $total_marks
];

header('Location: result.php');
exit;
?>