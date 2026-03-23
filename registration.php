<?php
session_start();
include 'db_config.php';

// --- 1. SECURITY: አድሚን መሆኑን ማረጋገጥ ---
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$error_msg = "";
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 2. መምህር ለመመዝገብ ---
    if (isset($_POST['register_teacher'])) {
        $f_name = mysqli_real_escape_string($conn, trim($_POST['t_first_name']));
        $l_name = mysqli_real_escape_string($conn, trim($_POST['t_last_name']));
        $email  = mysqli_real_escape_string($conn, trim($_POST['t_email']));
        $phone  = mysqli_real_escape_string($conn, trim($_POST['t_phone']));
        $subject = $_POST['specialization'];

        $check = mysqli_query($conn, "SELECT email FROM teachers WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error_msg = "ስህተት፡ ይህ መምህር ቀድሞ ተመዝግቧል (Email duplicated)!";
        } else {
            $username = "t_" . strtolower(substr($f_name, 0, 3)) . rand(10, 99);
            $password = password_hash("teacher123", PASSWORD_DEFAULT);
            $user_sql = "INSERT INTO users (username, password, role, full_name) VALUES ('$username', '$password', 'teacher', '$f_name $l_name')";
            if (mysqli_query($conn, $user_sql)) {
                $user_id = mysqli_insert_id($conn);
                $sql = "INSERT INTO teachers (user_id, first_name, last_name, email, phone, subject) VALUES ('$user_id', '$f_name', '$l_name', '$email', '$phone', '$subject')";
                mysqli_query($conn, $sql);
                $success_msg = "መምህር $f_name ተመዝግቧል! Username: $username";
            }
        }
    }

    // --- 3. ተማሪ ለመመዝገብ ---
    elseif (isset($_POST['register_student'])) {
        $f_name = mysqli_real_escape_string($conn, trim($_POST['first_name']));
        $l_name = mysqli_real_escape_string($conn, trim($_POST['last_name']));
        $email  = mysqli_real_escape_string($conn, trim($_POST['s_email']));
        $phone  = mysqli_real_escape_string($conn, trim($_POST['s_phone']));
        $class_id = $_POST['class_id'];

        $check = mysqli_query($conn, "SELECT email FROM students WHERE email='$email' AND email != ''");
        if (mysqli_num_rows($check) > 0) {
            $error_msg = "ስህተት፡ የተማሪው ኢሜይል ቀድሞ ተመዝግቧል!";
        } else {
            $username = "s_" . strtolower(substr($f_name, 0, 3)) . rand(100, 999);
            $password = password_hash("student123", PASSWORD_DEFAULT);
            $user_sql = "INSERT INTO users (username, password, role, full_name) VALUES ('$username', '$password', 'student', '$f_name $l_name')";
            if (mysqli_query($conn, $user_sql)) {
                $user_id = mysqli_insert_id($conn);
                $sql = "INSERT INTO students (user_id, first_name, last_name, gender, date_of_birth, email, phone, class_id) VALUES ('$user_id', '$f_name', '$l_name', '{$_POST['gender']}', '{$_POST['date_of_birth']}', '$email', '$phone', '$class_id')";
                mysqli_query($conn, $sql);
                $success_msg = "ተማሪ $f_name ተመዝግቧል! Username: $username";
            }
        }
    }

    // --- 4. ወላጅ ለመመዝገብ ---
    elseif (isset($_POST['register_parent'])) {
        $f_name = mysqli_real_escape_string($conn, trim($_POST['p_first_name']));
        $l_name = mysqli_real_escape_string($conn, trim($_POST['p_last_name']));
        $email  = mysqli_real_escape_string($conn, trim($_POST['p_email']));
        $phone  = mysqli_real_escape_string($conn, trim($_POST['p_phone']));
        $s_id   = $_POST['student_id'];

        $check = mysqli_query($conn, "SELECT email FROM parents WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error_msg = "ስህተት፡ ይህ የወላጅ ኢሜይል ቀድሞ ተመዝግቧል!";
        } else {
            $username = "p_" . strtolower(substr($f_name, 0, 3)) . rand(10, 99);
            $password = password_hash("parent123", PASSWORD_DEFAULT);
            $user_sql = "INSERT INTO users (username, password, role, full_name) VALUES ('$username', '$password', 'parent', '$f_name $l_name')";
            if (mysqli_query($conn, $user_sql)) {
                $user_id = mysqli_insert_id($conn);
                $sql = "INSERT INTO parents (user_id, first_name, last_name, email, phone, student_id) VALUES ('$user_id', '$f_name', '$l_name', '$email', '$phone', '$s_id')";
                mysqli_query($conn, $sql);
                $success_msg = "ወላጅ $f_name ተመዝግቧል! Username: $username";
            }
        }
    }
}

$classes = mysqli_query($conn, "SELECT id, class_name FROM classes");
$students = mysqli_query($conn, "SELECT student_id, first_name, last_name FROM students");
$subjects = mysqli_query($conn, "SELECT subject_name FROM subjects"); 
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>Registration Center | SMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1100px; margin: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-box { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .full-width { grid-column: span 2; }
        .alert { padding: 15px; border-radius: 6px; text-align: center; margin-bottom: 20px; font-weight: bold; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        input.invalid { border: 2px solid #e74a3b !important; background-color: #fff1f0; }
        .error-text { color: #e74a3b; font-size: 11px; margin-top: -6px; margin-bottom: 8px; display: none; }
        input, select { width: 100%; padding: 12px; margin: 8px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; border: none; color: white; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 5px; }
        .btn-t { background: #36b9cc; } .btn-s { background: #1cc88a; } .btn-p { background: #f6c23e; }
        h3 { color: #4e73df; border-bottom: 2px solid #eee; padding-bottom: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="full-width">
        <a href="admin_dashboard.php" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> ወደ ዳሽቦርድ</a>
        <h2 style="text-align:center;">የምዝገባ ማዕከል</h2>
        <?php if($success_msg): ?> <div class="alert alert-success"><?= $success_msg ?></div> <?php endif; ?>
        <?php if($error_msg): ?> <div class="alert alert-danger"><?= $error_msg ?></div> <?php endif; ?>
    </div>

    <div class="form-box">
        <h3><i class="fas fa-chalkboard-teacher"></i> መምህር መመዝገቢያ</h3>
        <form method="POST" onsubmit="return validateForm(this)">
            <input type="text" name="t_first_name" placeholder="First Name" required>
            <div class="error-text">ስም ፊደላት ብቻ መሆን አለበት!</div>
            <input type="text" name="t_last_name" placeholder="Last Name" required>
            <div class="error-text">ስም ፊደላት ብቻ መሆን አለበት!</div>
            <input type="email" name="t_email" placeholder="Teacher Email" required>
            <div class="error-text">ትክክለኛ ኢሜይል ያስገቡ!</div>
            <input type="text" name="t_phone" placeholder="Phone (09.../07...)" required>
            <div class="error-text">ስልክ በ 09/07 ይጀምር (10 ቁጥር)!</div>
            <select name="specialization" required>
                <option value="">ትምህርት ይምረጡ</option>
                <?php mysqli_data_seek($subjects, 0); while($sub = mysqli_fetch_assoc($subjects)): ?>
                    <option value="<?= $sub['subject_name'] ?>"><?= $sub['subject_name'] ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="register_teacher" class="btn btn-t">መዝግብ</button>
        </form>
    </div>

    <div class="form-box">
        <h3><i class="fas fa-user-graduate"></i> ተማሪ መመዝገቢያ</h3>
        <form method="POST" onsubmit="return validateForm(this)">
            <input type="text" name="first_name" placeholder="First Name" required>
            <div class="error-text">ስም ፊደላት ብቻ!</div>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <div class="error-text">ስም ፊደላት ብቻ!</div>
            <input type="email" name="s_email" placeholder="Email (ካለ)">
            <div class="error-text">ትክክለኛ ኢሜይል!</div>
            <input type="text" name="s_phone" placeholder="Phone (ካለ)">
            <div class="error-text">ስልክ 10 ቁጥር መሆን አለበት!</div>
            <select name="gender" required><option value="Male">Male</option><option value="Female">Female</option></select>
            <input type="date" name="date_of_birth" required>
            <select name="class_id" required>
                <option value="">ክፍል ይምረጡ</option>
                <?php mysqli_data_seek($classes, 0); while($c = mysqli_fetch_assoc($classes)): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['class_name'] ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="register_student" class="btn btn-s">መዝግብ</button>
        </form>
    </div>

    <div class="form-box full-width">
        <h3><i class="fas fa-user-friends"></i> ወላጅ መመዝገቢያ</h3>
        <form method="POST" onsubmit="return validateForm(this)" style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
            <div>
                <input type="text" name="p_first_name" placeholder="Parent First Name" required>
                <div class="error-text">ስም ፊደላት ብቻ!</div>
            </div>
            <div>
                <input type="text" name="p_last_name" placeholder="Parent Last Name" required>
                <div class="error-text">ስም ፊደላት ብቻ!</div>
            </div>
            <div>
                <input type="email" name="p_email" placeholder="Parent Email" required>
                <div class="error-text">ትክክለኛ ኢሜይል!</div>
            </div>
            <div>
                <input type="text" name="p_phone" placeholder="Parent Phone" required>
                <div class="error-text">ስልክ በ 09/07 ይጀምር!</div>
            </div>
            <select name="student_id" required>
                <option value="">ልጅዎን ይምረጡ</option>
                <?php mysqli_data_seek($students, 0); while($s = mysqli_fetch_assoc($students)): ?>
                    <option value="<?= $s['student_id'] ?>"><?= $s['first_name'] ?> <?= $s['last_name'] ?></option>
                <?php endwhile; ?>
            </select>
            <button type="submit" name="register_parent" class="btn btn-p">ወላጅ መዝግብ</button>
        </form>
    </div>
</div>

<script>
function validateForm(form) {
    let isValid = true;
    const nameRegex = /^[a-zA-Z\s]+$/;
    const phoneRegex = /^(09|07)\d{8}$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // ሁሉንም inputs ቼክ ማድረግ
    const inputs = form.querySelectorAll('input');
    
    inputs.forEach(input => {
        let fieldValid = true;
        let msg = "";

        // 1. የስም ቼክ (ፊደል ብቻ)
        if (input.name.includes('name')) {
            if (!nameRegex.test(input.value)) {
                fieldValid = false;
                msg = "ስም ፊደላት ብቻ መሆን አለበት!";
            }
        }
        // 2. የስልክ ቼክ
        else if (input.name.includes('phone') && input.value !== "") {
            if (!phoneRegex.test(input.value)) {
                fieldValid = false;
                msg = "ትክክለኛ ስልክ (09/07...) ያስገቡ!";
            }
        }
        // 3. የኢሜይል ቼክ
        else if (input.type === 'email' && input.value !== "") {
            if (!emailRegex.test(input.value)) {
                fieldValid = false;
                msg = "ትክክለኛ ኢሜይል ያስገቡ!";
            }
        }

        if (!fieldValid) {
            input.classList.add('invalid');
            const errDiv = input.nextElementSibling;
            if (errDiv && errDiv.classList.contains('error-text')) {
                errDiv.innerText = msg;
                errDiv.style.display = 'block';
            }
            isValid = false;
        } else {
            input.classList.remove('invalid');
            const errDiv = input.nextElementSibling;
            if (errDiv && errDiv.classList.contains('error-text')) {
                errDiv.style.display = 'none';
            }
        }
    });

    return isValid;
}
</script>

</body>
</html>