<?php
session_start();
include 'db_config.php';
// ስህተት ካለ እንዲያሳየን
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // 1. ለአድሚን መፈተሻ (Plain Text Password)
    $admin_sql = "SELECT * FROM admins WHERE username = '$username'";
    $admin_result = mysqli_query($conn, $admin_sql);

    if ($admin_result && mysqli_num_rows($admin_result) === 1) {
        $user = mysqli_fetch_assoc($admin_result);
        if ($password === $user['password_hash']) {
            $_SESSION['user_id'] = $user['admin_id'];
            $_SESSION['user_role'] = 'admin';
            $_SESSION['user_name'] = $user['full_name'];
            header("Location: admin_dashboard.php");
            exit();
        }
    }

    // 2. ለመምህራን መፈተሻ
    $teacher_sql = "SELECT * FROM teachers WHERE email = '$username' AND phone = '$password'";
    $teacher_result = mysqli_query($conn, $teacher_sql);

    if ($teacher_result && mysqli_num_rows($teacher_result) === 1) {
        $user = mysqli_fetch_assoc($teacher_result);
        $_SESSION['user_id'] = $user['teacher_id'];
        $_SESSION['user_role'] = 'teacher';
        $_SESSION['user_name'] = $user['first_name'] . " " . $user['last_name'];
        header("Location: teacher_dashboard.php");
        exit();
    }

    // 3. ለተማሪዎች መፈተሻ
    $student_sql = "SELECT * FROM students WHERE email = '$username' AND student_id = '$password'";
    $student_result = mysqli_query($conn, $student_sql);

    if ($student_result && mysqli_num_rows($student_result) === 1) {
        $user = mysqli_fetch_assoc($student_result);
        $_SESSION['user_id'] = $user['student_id'];
        $_SESSION['user_role'] = 'student';
        $_SESSION['user_name'] = $user['first_name'] . " " . $user['last_name'];
        header("Location: student_dashboard.php");
        exit();
    }

    // 4. ለወላጆች መፈተሻ
    $parent_sql = "SELECT * FROM parents WHERE email = '$username' AND phone = '$password'";
    $parent_result = mysqli_query($conn, $parent_sql);

    if ($parent_result && mysqli_num_rows($parent_result) === 1) {
        $user = mysqli_fetch_assoc($parent_result);
        $_SESSION['user_id'] = $user['parent_id'];
        $_SESSION['user_role'] = 'parent';
        $_SESSION['user_name'] = $user['first_name'] . " " . $user['last_name'];
        header("Location: parent_dashboard.php");
        exit();
    }

    // መረጃው ዳታቤዝ ውስጥ ከሌለ
    header("Location: login.php?error=invalid");
    exit();
}
?>