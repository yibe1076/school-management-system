<?php
session_start();
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_all'])) {
    $user_id = $_SESSION['user_id'];
    
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_pass = $_POST['new_password'];

    // 1. የ Students table ማሻሻል
    $update_student = "UPDATE students SET phone='$phone', email='$email' WHERE user_id='$user_id'";
    mysqli_query($conn, $update_student);

    // 2. የ Users table ማሻሻል (Username)
    // እዚህ ጋር u.id ስለሆነ 'WHERE id' እንጠቀማለን
    $update_user = "UPDATE users SET username='$username' WHERE id='$user_id'";
    mysqli_query($conn, $update_user);

    // 3. Password መቀየር ከተፈለገ
    if (!empty($new_pass)) {
        $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        $update_pass = "UPDATE users SET password='$hashed_pass' WHERE id='$user_id'";
        mysqli_query($conn, $update_pass);
    }

    // 4. ፎቶ አፕሎድ
    if (!empty($_FILES['profile_pic']['name'])) {
        $img_name = time() . "_" . $_FILES['profile_pic']['name'];
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], 'uploads/' . $img_name)) {
            mysqli_query($conn, "UPDATE students SET profile_image='$img_name' WHERE user_id='$user_id'");
        }
    }

    echo "<script>alert('መረጃዎ በተሳካ ሁኔታ ተሻሽሏል!'); window.location.href='student_dashboard.php';</script>";
} else {
    header("Location: student_dashboard.php");
}
?>