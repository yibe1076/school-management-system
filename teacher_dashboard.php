<?php
session_start();
include 'db_config.php';

// 1. መምህር መሆኑን ማረጋገጥ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$teacher_name = $_SESSION['user_name'];

// 2. የመምህሩን መረጃ ማግኘት
$teacher_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT teacher_id, profile_image FROM teachers WHERE user_id = '$user_id'"));
$teacher_id = $teacher_info['teacher_id'];
$profile_img = !empty($teacher_info['profile_image']) ? 'uploads/'.$teacher_info['profile_image'] : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';

// 3. የሚያስተምራቸውን ተማሪዎች ዝርዝር ማምጣት
$students_query = "SELECT s.student_id, s.first_name, s.last_name, c.class_name, c.section 
                   FROM students s 
                   JOIN classes c ON s.class_id = c.id 
                   WHERE c.teacher_id = '$teacher_id'";
$students_result = mysqli_query($conn, $students_query);

// 4. የመምህሩን የክፍለ ጊዜ ፕሮግራም ማምጣት (ከአዲሱ schedules table)
$schedule_query = "SELECT day_of_week, subject_name, class_name, start_time, end_time, room_number 
                   FROM schedules 
                   WHERE teacher_id = '$teacher_id' 
                   ORDER BY FIELD(day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time";
$schedule_result = mysqli_query($conn, $schedule_query);
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard | SMS Ethiopia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #4e73df; --dark: #2c3e50; --bg: #f8f9fc; --success: #1cc88a; --info: #36b9cc; --warning: #f6c23e; --danger: #e74a3b; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; display: flex; scroll-behavior: smooth; }
        .sidebar { width: 250px; background: var(--dark); min-height: 100vh; color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 250px; flex: 1; padding: 30px; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; font-size: 14px; }
        th { background: #f8f9fc; color: #333; font-weight: 600; }
        .profile-img { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary); margin-bottom: 10px; }
        .nav-links { list-style: none; padding: 0; margin-top: 20px; }
        .nav-links li { padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .nav-links a { color: rgba(255,255,255,0.8); text-decoration: none; display: flex; align-items: center; gap: 10px; transition: 0.3s; }
        .nav-links a:hover { color: white; transform: translateX(5px); }
        .btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 14px; cursor: pointer; border: none; display: inline-block; transition: 0.3s; }
        .btn-grade { background: var(--success); color: white; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
    </style>
</head>
<body>

<nav class="sidebar">
    <div style="text-align:center;">
        <img src="<?php echo $profile_img; ?>" class="profile-img">
        <h3 style="margin: 10px 0 5px;"><?php echo $teacher_name; ?></h3>
        <p style="font-size:12px; color:#36b9cc; margin-bottom: 20px;">የመምህር መለያ: #<?php echo $teacher_id; ?></p>
    </div>
    <ul class="nav-links">
        <li><a href="#students"><i class="fas fa-users"></i> የተማሪዎች ዝርዝር</a></li>
        <li><a href="#attendance"><i class="fas fa-calendar-check"></i> መገኘት መመዝገቢያ</a></li>
        <li><a href="#add-grade"><i class="fas fa-plus-circle"></i> ውጤት ማስገቢያ</a></li>
        <li><a href="#schedule"><i class="fas fa-calendar-alt"></i> የክፍለ ጊዜ ፕሮግራም</a></li>
        <li><a href="#profile"><i class="fas fa-user-cog"></i> ፕሮፋይል ማስተካከያ</a></li>
        <li style="margin-top: 20px;"><a href="logout.php" style="color:#e74a3b;"><i class="fas fa-sign-out-alt"></i> ውጣ (Logout)</a></li>
    </ul>
</nav>

<main class="main-content">
    
    <div id="students" class="card">
        <h2><i class="fas fa-user-graduate" style="color:var(--primary);"></i> የእርስዎ ተማሪዎች</h2>
        <table>
            <thead>
                <tr>
                    <th>መለያ (ID)</th>
                    <th>ሙሉ ስም</th>
                    <th>ክፍል</th>
                    <th>ሴክሽን</th>
                    <th>ድርጊት</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($students_result) > 0): ?>
                    <?php mysqli_data_seek($students_result, 0); 
                    while($row = mysqli_fetch_assoc($students_result)): ?>
                    <tr>
                        <td><?php echo $row['student_id']; ?></td>
                        <td><?php echo $row['first_name']." ".$row['last_name']; ?></td>
                        <td><?php echo $row['class_name']; ?></td>
                        <td><?php echo $row['section']; ?></td>
                        <td><a href="#add-grade" class="btn btn-grade" style="padding: 5px 10px; font-size: 12px;">ውጤት ሙላ</a></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center;">ምንም የተመደበ ተማሪ የለም።</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="attendance" class="card">
        <h2><i class="fas fa-check-square" style="color:var(--info);"></i> የተማሪዎች መገኘት መመዝገቢያ</h2>
        <form action="save_attendance.php" method="POST">
            <div style="margin-bottom: 15px; width: 250px;">
                <label>ቀን ይምረጡ</label>
                <input type="date" name="att_date" value="<?php echo date('Y-m-d'); ?>" class="form-control" required>
            </div>
            <table>
                <thead>
                    <tr><th>የተማሪ ስም</th><th>ሁኔታ (Status)</th></tr>
                </thead>
                <tbody>
                    <?php mysqli_data_seek($students_result, 0);
                    while($row = mysqli_fetch_assoc($students_result)): ?>
                    <tr>
                        <td><?php echo $row['first_name']." ".$row['last_name']; ?></td>
                        <td>
                            <input type="checkbox" name="attendance[<?php echo $row['student_id']; ?>]" value="Present" checked> መጥቷል
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <br>
            <button type="submit" class="btn" style="background: var(--info); color:white;">መገኘት መዝግብ</button>
        </form>
    </div>

    <div id="add-grade" class="card">
        <h2><i class="fas fa-pen-alt" style="color:var(--success);"></i> ውጤት መመዝገቢያ</h2>
        <form action="add_grade.php" method="POST">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                <div>
                    <label>ተማሪ ይምረጡ</label>
                    <select name="student_id" class="form-control" required>
                        <?php 
                        mysqli_data_seek($students_result, 0);
                        while($s = mysqli_fetch_assoc($students_result)) {
                            echo "<option value='".$s['student_id']."'>".$s['first_name']." ".$s['last_name']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label>የትምህርት አይነት</label>
                    <input type="text" name="subject" placeholder="ምሳሌ፡ Mathematics" class="form-control" required>
                </div>
                <div>
                    <label>ውጤት (Score)</label>
                    <input type="number" name="score" min="0" max="100" class="form-control" required>
                </div>
                <div>
                    <label>የፈተና አይነት</label>
                    <select name="type" class="form-control">
                        <option>Mid Exam</option>
                        <option>Final Exam</option>
                        <option>Assignment</option>
                        <option>Quiz</option>
                    </select>
                </div>
            </div>
            <br>
            <button type="submit" class="btn btn-grade" style="width: 200px;">ውጤት መዝግብ</button>
        </form>
    </div>

    <div id="schedule" class="card">
        <h2><i class="fas fa-clock" style="color:var(--warning);"></i> የእርስዎ የክፍለ ጊዜ ፕሮግራም</h2>
        <table>
            <thead>
                <tr>
                    <th>ቀን</th>
                    <th>ትምህርት</th>
                    <th>ክፍል</th>
                    <th>ሰዓት</th>
                    <th>ክፍል ቁጥር</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($schedule_result) > 0): ?>
                    <?php while($s_row = mysqli_fetch_assoc($schedule_result)): ?>
                    <tr>
                        <td><strong><?php echo $s_row['day_of_week']; ?></strong></td>
                        <td><?php echo $s_row['subject_name']; ?></td>
                        <td><?php echo $s_row['class_name']; ?></td>
                        <td><?php echo date("g:i A", strtotime($s_row['start_time']))." - ".date("g:i A", strtotime($s_row['end_time'])); ?></td>
                        <td><span style="background:#eee; padding:3px 8px; border-radius:4px;"><?php echo $s_row['room_number']; ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center; color:#999;">ምንም የተመደበ ፕሮግራም የለም።</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="profile" class="card">
        <h2><i class="fas fa-user-edit" style="color: var(--info);"></i> ፕሮፋይል ማስተካከያ</h2>
        <form action="update_teacher_profile.php" method="POST" enctype="multipart/form-data">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px;">
                <div style="grid-column: span 2;">
                    <label>ፕሮፋይል ፎቶ ቀይር</label>
                    <input type="file" name="profile_pic" accept="image/*" class="form-control">
                </div>
                <div>
                    <label>ስልክ ቁጥር</label>
                    <input type="tel" name="phone" placeholder="አዲስ ስልክ ቁጥር" class="form-control">
                </div>
                  <div>
               
                <div>
                    <label>አዲስ Password (ለመቀየር ካልፈለጉ ባዶ ይተውት)</label>
                    <input type="password" name="new_password" placeholder="********" class="form-control">
                </div>
                <div>
                    <label>ኢሜይል</label>
                    <input type="email" name="email" placeholder="አዲስ ኢሜይል" class="form-control">
                </div>
            </div>
            <br>
            <button type="submit" class="btn" style="background: var(--info); color:white; width:200px;">መረጃ አሻሽል</button>
        </form>
    </div>

</main>

</body>
</html>