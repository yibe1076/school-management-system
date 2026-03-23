<?php
include 'db_config.php';

$message = "";

// 1. መረጃውን ከዳታቤዝ ማምጣት (ለመጀመሪያ ጊዜ ሲከፈት)
$query = "SELECT * FROM settings WHERE id = 1";
$result = mysqli_query($conn, $query);
$settings = mysqli_fetch_assoc($result);

// 2. የ "Update" ቁልፍ ሲጫን
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $s_name = mysqli_real_escape_string($conn, $_POST['school_name']);
    $s_email = mysqli_real_escape_string($conn, $_POST['school_email']);
    $s_phone = mysqli_real_escape_string($conn, $_POST['school_phone']);
    $s_address = mysqli_real_escape_string($conn, $_POST['school_address']);
    $a_year = mysqli_real_escape_string($conn, $_POST['academic_year']);

    $update_sql = "UPDATE settings SET 
                    school_name='$s_name', 
                    school_email='$s_email', 
                    school_phone='$s_phone', 
                    school_address='$s_address', 
                    academic_year='$a_year' 
                    WHERE id = 1";

    if (mysqli_query($conn, $update_sql)) {
        echo "<script>alert('ቅንጅቶች በተሳካ ሁኔታ ተቀይረዋል!'); window.location.href='settings.php';</script>";
    } else {
        $message = "ስህተት፦ " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>System Settings | የሲስተም ቅንጅቶች</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fc; padding: 40px; }
        .settings-card { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        h2 { color: #4e73df; border-bottom: 2px solid #eaecf4; padding-bottom: 15px; }
        label { display: block; margin-top: 15 thumb; font-weight: bold; color: #5a5c69; margin-bottom: 5px; }
        input, textarea { width: 100%; padding: 12px; border: 1px solid #d1d3e2; border-radius: 5px; box-sizing: border-box; font-size: 15px; margin-bottom: 15px; }
        .btn-update { background-color: #4e73df; color: white; border: none; padding: 15px 25px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; font-weight: bold; }
        .btn-update:hover { background-color: #2e59d9; }
        .back-link { text-decoration: none; color: #858796; font-size: 14px; margin-bottom: 20px; display: inline-block; }
    </style>
</head>
<body>

<div class="settings-card">
    <a href="admin_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> ወደ ዳሽቦርድ ተመለስ</a>
    <h2><i class="fas fa-cogs"></i> System Settings</h2>
    
    <form action="settings.php" method="POST">
        <label>የትምህርት ቤቱ ስም (School Name)</label>
        <input type="text" name="school_name" value="<?php echo $settings['school_name']; ?>" required>

        <label>ኢሜይል (School Email)</label>
        <input type="email" name="school_email" value="<?php echo $settings['school_email']; ?>">

        <label>ስልክ ቁጥር (Phone)</label>
        <input type="text" name="school_phone" value="<?php echo $settings['school_phone']; ?>">

        <label>የትምህርት ዘመን (Academic Year)</label>
        <input type="text" name="academic_year" value="<?php echo $settings['academic_year']; ?>" placeholder="e.g. 2016 E.C">

        <label>አድራሻ (Address)</label>
        <textarea name="school_address" rows="3"><?php echo $settings['school_address']; ?></textarea>

        <button type="submit" class="btn-update">አሁኑኑ ቀይር (Update Settings)</button>
    </form>
</div>

</body>
</html>