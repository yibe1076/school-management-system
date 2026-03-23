<?php
session_start();
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $score = mysqli_real_escape_string($conn, $_POST['score']);
    $exam_type = mysqli_real_escape_string($conn, $_POST['type']);

    $sql = "INSERT INTO grades (student_id, subject, score, exam_type, date_recorded) 
            VALUES ('$student_id', '$subject', '$score', '$exam_type', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('ውጤት በትክክል ተመዝግቧል!'); window.location.href='teacher_dashboard.php#add-grade';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>