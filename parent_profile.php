<?php
session_start();
include 'db_config.php';

// 1. ወላጅ መሆኑን ማረጋገጥ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'parent') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

// 2. መረጃ ሲታደስ (Update Logic)
if (isset($_POST['update_profile'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']); // ከፎርሙ 'phone' ተብሎ የሚመጣውን ይቀበላል
    $new_pass = $_POST['new_password'];

    // በዳታቤዝህ ምስል መሠረት 'phone' የሚለውን ኮለምን ይጠቀማል
    $update_p = "UPDATE parents SET first_name='$fname', last_name='$lname', phone='$phone' WHERE user_id='$user_id'";
    
    if (mysqli_query($conn, $update_p)) {
        $success_msg = "ፕሮፋይልዎ በስኬት ታድሷል!";
        
        // የይለፍ ቃል ከተጻፈ ብቻ ይቀይር
        if (!empty($new_pass)) {
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $update_u = "UPDATE users SET password='$hashed_pass' WHERE id='$user_id'";
            mysqli_query($conn, $update_u);
            $success_msg .= " የይለፍ ቃልም ተቀይሯል።";
        }
    } else {
        $error_msg = "ስህተት አጋጥሟል፦ " . mysqli_error($conn);
    }
}

// 3. የወላጁን ነባር መረጃ ማምጣት
$parent_query = "SELECT p.*, u.username FROM parents p 
                JOIN users u ON p.user_id = u.id 
                WHERE p.user_id = '$user_id'";
$parent_res = mysqli_query($conn, $parent_query);

if ($parent_res && mysqli_num_rows($parent_res) > 0) {
    $p_data = mysqli_fetch_assoc($parent_res);
} else {
    $p_data = [
        'first_name' => '',
        'last_name' => '',
        'phone' => '',
        'email' => '',
        'username' => ''
    ];
    $error_msg = "የወላጅ መረጃ በዳታቤዝ ውስጥ አልተገኘም።";
}
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Update | SMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #4e73df; --dark: #2c3e50; --bg: #f8f9fc; --success: #1cc88a; --danger: #e74a3b; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--bg); margin: 0; padding: 20px; }
        .profile-card { max-width: 500px; margin: 40px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        h2 { color: var(--dark); text-align: center; margin-bottom: 25px; font-weight: 600; }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 7px; color: #555; font-size: 14px; font-weight: 500; }
        input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; transition: 0.3s; }
        input:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 5px rgba(78,115,223,0.2); }
        .btn-update { width: 100%; padding: 12px; background: var(--primary); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 600; margin-top: 10px; transition: 0.3s; }
        .btn-update:hover { background: #2e59d9; transform: translateY(-1px); }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; text-align: center; }
        .alert-success { background: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .alert-error { background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        .back-link { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #858796; font-size: 14px; }
        hr { border: 0; border-top: 1px solid #eee; margin: 25px 0; }
    </style>
</head>
<body>

<div class="profile-card">
    <h2><i class="fas fa-user-edit"></i> ፕሮፋይል ማስተካከያ</h2>

    <?php if($success_msg): ?> <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success_msg; ?></div> <?php endif; ?>
    <?php if($error_msg): ?> <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> <?php echo $error_msg; ?></div> <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label><i class="fas fa-user"></i> የመጀመሪያ ስም</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($p_data['first_name'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-user"></i> የአባት ስም</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($p_data['last_name'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-phone"></i> ስልክ ቁጥር</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($p_data['phone'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> ኢሜይል (አይቀየርም)</label>
            <input type="text" value="<?php echo htmlspecialchars($p_data['email'] ?? ''); ?>" disabled style="background: #f1f3f5; cursor: not-allowed;">
        </div>
        
        <hr>
        <div class="form-group">
            <label><i class="fas fa-key"></i> አዲስ የይለፍ ቃል (መቀየር ካልፈለጉ ባዶ ይተውት)</label>
            <input type="password" name="new_password" placeholder="አዲስ ምስጢር ቁጥር ይጻፉ">
        </div>
        
        <button type="submit" name="update_profile" class="btn-update">
            <i class="fas fa-save"></i> መረጃውን አድስ
        </button>
    </form>

    <a href="parent_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> ወደ ዳሽቦርድ ተመለስ</a>
</div>

</body>
</html>