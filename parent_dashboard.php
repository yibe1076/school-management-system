<?php
session_start();
include 'db_config.php';

// 1. ወላጅ መሆኑን ማረጋገጥ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'parent') {
    header("Location: login.php");
    exit();
}

$user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);

// 2. የወላጁን መረጃ ማግኘት
$parent_query = "SELECT parent_id, first_name, last_name, student_id FROM parents WHERE user_id = '$user_id'";
$parent_res = mysqli_query($conn, $parent_query);
$parent_info = mysqli_fetch_assoc($parent_res);

$parent_name = $parent_info['first_name'] ?? 'ወላጅ';
$st_id = $parent_info['student_id'] ?? null;
$p_id = $parent_info['parent_id'] ?? null;

if (empty($st_id)) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h2>ምንም የተያያዘ ተማሪ የለም።</h2>
            <p>እባክዎ መጀመሪያ ተማሪ እንዲያያዝልዎ አስተዳዳሪውን ይጠይቁ።</p>
            <a href='logout.php'>ውጣ</a>
         </div>");
}

// 3. የተማሪውን መረጃ ማምጣት
$student_query = "SELECT s.*, c.class_name FROM students s 
                  JOIN classes c ON s.class_id = c.id 
                  WHERE s.student_id = '$st_id'";
$student_result = mysqli_query($conn, $student_query);
$student_data = mysqli_fetch_assoc($student_result);

// 4. የልጁን ውጤት ማምጣት
$grades_query = "SELECT * FROM grades WHERE student_id = '$st_id' ORDER BY date_recorded DESC";
$grades = mysqli_query($conn, $grades_query);

// 5. የዛሬ መገኘት ማየት
$today = date("Y-m-d");
$attendance_query = "SELECT status FROM attendance WHERE student_id = '$st_id' AND attendance_date = '$today'";
$attendance_res = mysqli_query($conn, $attendance_query);
$attendance_data = mysqli_fetch_assoc($attendance_res);

// 6. የክፍያ ሁኔታ
$fee_query = "SELECT * FROM fees WHERE student_id = '$st_id' ORDER BY id DESC LIMIT 1";
$fee_res = mysqli_query($conn, $fee_query);
$fee = ($fee_res) ? mysqli_fetch_assoc($fee_res) : null;

// 7. የክፍለ ጊዜ ፕሮግራም
$schedule_query = "SELECT subject_name, day_of_week, start_time, end_time, room_number 
                   FROM schedules 
                   WHERE class_id = (SELECT class_id FROM students WHERE student_id = '$st_id')
                   ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time";
$schedule_res = mysqli_query($conn, $schedule_query);

// 8. ቅሬታ ለመላክ
if (isset($_POST['send_feedback'])) {
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $insert_feedback = "INSERT INTO feedbacks (parent_id, student_id, subject, message, status) 
                        VALUES ('$p_id', '$st_id', '$subject', '$message', 'pending')";
    
    if (mysqli_query($conn, $insert_feedback)) {
        echo "<script>alert('መልዕክትዎ በስኬት ተልኳል!'); window.location.href='parent_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// 9. ከአድሚን የመጡ ምላሾችን ማምጣት
$replies_query = "SELECT * FROM feedbacks WHERE parent_id = '$p_id' AND admin_reply IS NOT NULL ORDER BY id DESC";
$replies_res = mysqli_query($conn, $replies_query);
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parent Dashboard | SMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #e74a3b; --dark: #2c3e50; --bg: #f8f9fc; --info: #36b9cc; --success: #1cc88a; --warning: #f6c23e; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; color: #333; }
        
        /* Navigation */
        header { background: var(--dark); color: white; padding: 15px 5%; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        header a { color: white; text-decoration: none; margin-left: 20px; font-size: 14px; transition: 0.3s; }
        header a:hover { color: var(--info); }

        .container { padding: 30px 5%; max-width: 1300px; margin: auto; display: grid; grid-template-columns: 320px 1fr; gap: 25px; }
        
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; border-top: 3px solid transparent; }
        .card-primary { border-top-color: var(--primary); }
        .card-info { border-top-color: var(--info); }
        
        h2 { border-bottom: 1px solid #eee; padding-bottom: 10px; font-size: 1.1rem; color: var(--dark); margin-top: 0; display: flex; align-items: center; gap: 10px; }
        
        /* Sidebar Styles */
        .student-profile img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 4px solid #f8f9fc; margin-bottom: 15px; }
        
        /* Tables */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; border-bottom: 1px solid #f1f1f1; text-align: left; font-size: 14px; }
        th { background: #fafafa; color: #666; font-weight: 600; }
        
        /* Status Badges */
        .status-badge { padding: 6px 12px; border-radius: 50px; font-size: 11px; font-weight: bold; }
        .present { background: #e6fffa; color: #234e52; }
        .absent { background: #fff5f5; color: #a02020; }
        .paid { background: #f0fff4; color: #22543d; }
        .unpaid { background: #fffaf0; color: #7b341e; }
        
        /* Feedback/Reply Box */
        .reply-box { background: #f0f7ff; border-left: 4px solid var(--info); padding: 15px; margin-top: 10px; border-radius: 4px; }
        
        /* Forms */
        input[type="text"], textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        .btn-send { background: var(--dark); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: 600; width: 100%; transition: 0.3s; }
        .btn-send:hover { background: #1a252f; }

        @media (max-width: 992px) { .container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<header>
    <div style="font-weight: bold; font-size: 1.2rem;"><i class="fas fa-school"></i> Parent Portal</div>
    <div>
        <span>ሰላም, <strong><?php echo htmlspecialchars($parent_name); ?></strong></span>
        <a href="parent_profile.php"><i class="fas fa-user-circle"></i> ፕሮፋይል</a>
        <a href="logout.php" style="color: #ff8a8a;"><i class="fas fa-sign-out-alt"></i> ውጣ</a>
    </div>
</header>

<div class="container">
    <div class="sidebar-info">
        <div class="card student-profile" style="text-align: center;">
            <?php 
                $photo = $student_data['photo'] ?? 'https://cdn-icons-png.flaticon.com/512/3135/3135810.png';
            ?>
            <img src="<?php echo htmlspecialchars($photo); ?>" alt="Student">
            <h3 style="margin:5px 0;"><?php echo htmlspecialchars(($student_data['first_name'] ?? 'ያልታወቀ') . " " . ($student_data['last_name'] ?? '')); ?></h3>
            <p style="color: #666; font-size: 14px;">ክፍል፦ <?php echo htmlspecialchars($student_data['class_name'] ?? 'ያልተመደበ'); ?></p>
            <hr style="border:0; border-top:1px solid #eee; margin:15px 0;">
            <p style="font-size: 14px; margin: 0;">የዛሬ መገኘት፦<br><br>
                <span class="status-badge <?php echo (isset($attendance_data['status']) && $attendance_data['status'] == 'Present') ? 'present' : 'absent'; ?>">
                    <i class="fas fa-fingerprint"></i> <?php echo $attendance_data['status'] ?? "ገና አልተመዘገበም"; ?>
                </span>
            </p>
        </div>

        <div class="card card-info">
            <h2><i class="fas fa-file-invoice-dollar" style="color: var(--primary);"></i> የክፍያ ሁኔታ</h2>
            <?php if($fee): ?>
                <div style="font-size: 15px;">
                    <p>ወቅታዊ ክፍያ፦ <strong><?php echo number_format($fee['amount'], 2); ?> ETB</strong></p>
                    <p>ሁኔታ፦ <span class="status-badge <?php echo ($fee['status'] == 'Paid') ? 'paid' : 'unpaid'; ?>"><?php echo $fee['status']; ?></span></p>
                </div>
            <?php else: ?>
                <p style="color: #888; font-size: 14px;">ምንም የክፍያ መረጃ የለም።</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="main-stats">
        <div class="card card-primary">
            <h2><i class="fas fa-chart-line" style="color: var(--primary);"></i> የልጅዎ የትምህርት ውጤት</h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr><th>ትምህርት</th><th>ውጤት</th><th>ቀን</th></tr>
                    </thead>
                    <tbody>
                        <?php if($grades && mysqli_num_rows($grades) > 0): ?>
                            <?php while($g = mysqli_fetch_assoc($grades)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($g['subject']); ?></td>
                                <td><strong style="color:var(--primary);"><?php echo $g['score']; ?>%</strong></td>
                                <td><?php echo date('M d, Y', strtotime($g['date_recorded'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align:center; color:#999;">ምንም ውጤት እስካሁን አልተመዘገበም</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-info">
            <h2><i class="fas fa-calendar-alt" style="color: var(--info);"></i> የክፍለ ጊዜ ፕሮግራም (Schedule)</h2>
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr><th>ቀን</th><th>ትምህርት</th><th>ሰዓት</th><th>ክፍል ቁ.</th></tr>
                    </thead>
                    <tbody>
                        <?php if($schedule_res && mysqli_num_rows($schedule_res) > 0): ?>
                            <?php while($s = mysqli_fetch_assoc($schedule_res)): ?>
                            <tr>
                                <td><strong><?php echo $s['day_of_week']; ?></strong></td>
                                <td><?php echo htmlspecialchars($s['subject_name']); ?></td>
                                <td><i class="far fa-clock"></i> <?php echo date("g:i A", strtotime($s['start_time'])); ?></td>
                                <td><?php echo $s['room_number']; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center; color:#999;">ምንም ፕሮግራም አልተመዘገበም</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2><i class="fas fa-envelope-open-text" style="color: var(--success);"></i> ከአስተዳዳሪው የተሰጡ ምላሾች</h2>
            <?php if($replies_res && mysqli_num_rows($replies_res) > 0): ?>
                <?php while($rep = mysqli_fetch_assoc($replies_res)): ?>
                    <div style="margin-bottom: 20px; border-bottom: 1px solid #f9f9f9; padding-bottom: 15px;">
                        <span style="font-size: 12px; color: #999; float: right;"><?php echo date('M d', strtotime($rep['id'])); // ወይም ቀን ካለህ ?></span>
                        <strong style="display:block; color: var(--dark); margin-bottom: 5px;">ርዕስ፦ <?php echo htmlspecialchars($rep['subject']); ?></strong>
                        <p style="font-size: 13.5px; color: #666; margin: 5px 0; background: #fafafa; padding: 8px; border-radius: 5px;">እርስዎ፦ <?php echo htmlspecialchars($rep['message']); ?></p>
                        <div class="reply-box">
                            <i class="fas fa-comment-dots" style="color: var(--info);"></i> <strong>አስተዳዳሪ፦</strong> <?php echo htmlspecialchars($rep['admin_reply']); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color: #999; font-size: 14px; text-align: center;">ምንም ምላሽ የለም።</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2><i class="fas fa-paper-plane" style="color: var(--warning);"></i> ቅሬታ ወይም አስተያየት ይላኩ</h2>
            <form method="POST" action="">
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: bold;">የመልዕክት ርዕስ</label>
                    <input type="text" name="subject" placeholder="ለምሳሌ፦ ስለ ውጤት ጥያቄ" required>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="font-size: 13px; font-weight: bold;">ዝርዝር መልዕክት</label>
                    <textarea name="message" rows="4" placeholder="መልዕክትዎን እዚህ ይጻፉ..." required></textarea>
                </div>
                <button type="submit" name="send_feedback" class="btn-send">
                    <i class="fas fa-paper-plane"></i> መልዕክት ላክ
                </button>
            </form>
        </div>
    </div>
</div>

<footer style="text-align: center; padding: 20px; color: #999; font-size: 13px;">
    &copy; <?php echo date('Y'); ?> School Management System | All Rights Reserved.
</footer>

</body>
</html>