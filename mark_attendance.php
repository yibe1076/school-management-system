<?php
session_start();
include 'db_config.php';

if (isset($_GET['id']) && isset($_GET['status'])) {
    $s_id = $_GET['id'];
    $status = $_GET['status'];
    $date = date("Y-m-d");

    $sql = "INSERT INTO attendance (student_id, date, status) VALUES ('$s_id', '$date', '$status')";
    mysqli_query($conn, $sql);
    header("Location: teacher_dashboard.php");
}

$s_id = $_GET['id'];
?>
<!DOCTYPE html>
<html lang="am">
<head><title>Attendance</title></head>
<body style="text-align:center; padding:50px; font-family:sans-serif;">
    <h2>የተማሪ መገኘት መቆጣጠሪያ</h2>
    <p>ተማሪ መለያ #<?php echo $s_id; ?> ዛሬ ተገኝቷል?</p>
    <a href="mark_attendance.php?id=<?php echo $s_id; ?>&status=Present" style="padding:20px; background:green; color:white; text-decoration:none; margin:10px;">ተገኝቷል (Present)</a>
    <a href="mark_attendance.php?id=<?php echo $s_id; ?>&status=Absent" style="padding:20px; background:red; color:white; text-decoration:none; margin:10px;">አልመጣም (Absent)</a>
    <br><br>
    <a href="teacher_dashboard.php">ተመለስ</a>
</body>
</html>