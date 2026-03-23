<?php
session_start();
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $attendance_date = $_POST['att_date'];
    $teacher_user_id = $_SESSION['user_id'];
    
    // የመምህሩን ID ማግኘት
    $t_res = mysqli_query($conn, "SELECT teacher_id FROM teachers WHERE user_id = '$teacher_user_id'");
    $t_data = mysqli_fetch_assoc($t_res);
    $teacher_id = $t_data['teacher_id'];

    // የዚህ መምህር ተማሪዎችን በሙሉ ማምጣት
    $all_st = mysqli_query($conn, "SELECT student_id FROM students s JOIN classes c ON s.class_id = c.id WHERE c.teacher_id = '$teacher_id'");

    while ($st = mysqli_fetch_assoc($all_st)) {
        $sid = $st['student_id'];
        $status = isset($_POST['attendance'][$sid]) ? 'Present' : 'Absent';

        // ድግግሞሽ እንዳይኖር መጀመሪያ ማጥፋት
        mysqli_query($conn, "DELETE FROM attendance WHERE student_id = '$sid' AND attendance_date = '$attendance_date'");
        
        // አዲስ መመዝገብ
        mysqli_query($conn, "INSERT INTO attendance (student_id, status, attendance_date) VALUES ('$sid', '$status', '$attendance_date')");
    }

    echo "<script>alert('መገኘት ተመዝግቧል!'); window.location.href='teacher_dashboard.php#attendance';</script>";
}
?>