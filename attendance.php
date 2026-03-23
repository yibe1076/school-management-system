<?php
include 'db_config.php';
session_start();

$message = "";

// መገኘት ለመመዝገብ (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_attendance'])) {
    $date = mysqli_real_escape_string($conn, $_POST['attendance_date']);
    $status_array = $_POST['status']; 

    $success_count = 0;
    $error_count = 0;

    foreach ($status_array as $student_id => $status) {
        // 1. student_id ን በትክክል ማፅዳት (trim አስፈላጊ ነው)
        $student_id = mysqli_real_escape_string($conn, trim($student_id));
        $status = mysqli_real_escape_string($conn, $status);
        
        // 2. መጀመሪያ ተማሪው በ students ሰንጠረዥ ውስጥ መኖሩን ማረጋገጥ (Foreign Key ስህተትን ለመከላከል)
        $check_student = mysqli_query($conn, "SELECT student_id FROM students WHERE student_id = '$student_id'");
        
        if (mysqli_num_rows($check_student) > 0) {
            // 3. በዚያ ቀን ቀድሞ ተመዝግቦ እንደሆነ ቼክ ማድረግ
            $check_attendance = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id='$student_id' AND attendance_date='$date'");
            
            if (mysqli_num_rows($check_attendance) > 0) {
                $sql = "UPDATE attendance SET status='$status' WHERE student_id='$student_id' AND attendance_date='$date'";
            } else {
                $sql = "INSERT INTO attendance (student_id, status, attendance_date) VALUES ('$student_id', '$status', '$date')";
            }
            
            if (mysqli_query($conn, $sql)) {
                $success_count++;
            } else {
                $error_count++;
            }
        } else {
            $error_count++; // ተማሪው ካልተገኘ
        }
    }
    
    if ($error_count == 0) {
        $message = "<div class='alert success'>የ $success_count ተማሪዎች መገኘት በተሳካ ሁኔታ ተመዝግቧል!</div>";
    } else {
        $message = "<div class='alert error'>$success_count ተመዝግቧል፣ ግን በ $error_count ተማሪዎች ላይ ስህተት ተከስቷል (ተማሪዎቹ በሲስተሙ ላይኖሩ ይችላሉ)።</div>";
    }
}

// የተማሪዎች ዝርዝር ማውጣት
$students = mysqli_query($conn, "SELECT student_id, first_name, last_name FROM students ORDER BY first_name ASC");
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>Attendance Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fc; padding: 20px; }
        .container { max-width: 850px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        h2 { color: #2c3e50; border-bottom: 2px solid #4e73df; padding-bottom: 10px; display: flex; align-items: center; gap: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f1f3f9; color: #4e73df; text-transform: uppercase; font-size: 13px; }
        .radio-group label { margin-right: 15px; cursor: pointer; font-size: 14px; }
        .btn-save { background: #1cc88a; color: white; padding: 12px 25px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-top: 20px; transition: 0.3s; }
        .btn-save:hover { background: #17a673; }
        .alert { padding: 15px; border-radius: 5px; margin-bottom: 20px; font-weight: bold; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .date-picker { padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; margin-bottom: 10px; }
        .back-btn { text-decoration: none; color: #858796; margin-left: 15px; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fas fa-calendar-check"></i> የተማሪዎች መገኘት መቆጣጠሪያ</h2>
    <?php echo $message; ?>

    <form method="POST">
        <div style="background: #f8f9fc; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <label style="font-weight: bold;">የመገኘት ቀን፡ </label>
            <input type="date" name="attendance_date" value="<?php echo date('Y-m-d'); ?>" class="date-picker" required>
        </div>

        <table>
            <thead>
                <tr>
                    <th>መለያ (ID)</th>
                    <th>ሙሉ ስም</th>
                    <th>ሁኔታ (Attendance Status)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($students) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($students)): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['student_id']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></td>
                        <td>
                            <div class="radio-group">
                                <label><input type="radio" name="status[<?php echo $row['student_id']; ?>]" value="Present" checked> መጥቷል</label>
                                <label><input type="radio" name="status[<?php echo $row['student_id']; ?>]" value="Absent"> ቀርቷል</label>
                                <label><input type="radio" name="status[<?php echo $row['student_id']; ?>]" value="Late"> ዘግይቷል</label>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align: center; color: #e74a3b;">ምንም የተመዘገበ ተማሪ አልተገኘም!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <button type="submit" name="save_attendance" class="btn-save"><i class="fas fa-check-double"></i> መገኘት መዝግብ</button>
        <a href="admin_dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> ወደ ዳሽቦርድ</a>
    </form>
</div>

</body>
</html>