<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id'])) { die("መጀመሪያ ይግቡ!"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $new_email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // 1. ፎቶውን Upload የማድረግ ሂደት
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
        
        $file_ext = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
        $file_name = "teacher_" . $user_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            // በ teachers table ላይ profile_image column-ን update ማድረግ
            mysqli_query($conn, "UPDATE teachers SET profile_image = '$file_name' WHERE user_id = '$user_id'");
        }
    }

    // 2. ስልክ እና ኢሜይልን ማደስ
    $sql = "UPDATE teachers SET email = '$new_email', phone = '$new_phone' WHERE user_id = '$user_id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('ፕሮፋይልዎ ተስተካክሏል!'); window.location.href = 'teacher_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>