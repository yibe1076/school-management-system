<?php
session_start();
include 'db_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// የተማሪውን መረጃ ከሁለቱም table (users እና students) አገናኝቶ ማምጣት
// u.id ተጠቅመናል ምክንያቱም በ users table ዋናው መለያ id ስለሆነ
$student_info_query = "SELECT s.*, u.username FROM students s 
                       JOIN users u ON s.user_id = u.id 
                       WHERE s.user_id = '$user_id'";
$student_info_result = mysqli_query($conn, $student_info_query);
$student_data = mysqli_fetch_assoc($student_info_result);

$student_id = $student_data['student_id'];
$student_name = $student_data['first_name'] . " " . $student_data['last_name'];
$class_id = $student_data['class_id'];

// ፎቶ ከሌለው Default እንዲያሳይ
$user_img = !empty($student_data['profile_image']) ? 'uploads/'.$student_data['profile_image'] : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';

// የውጤት ማምጫ
$grade_query = "SELECT subject, score, date_recorded FROM grades WHERE student_id = '$student_id'";
$grades = mysqli_query($conn, $grade_query);

// የፕሮግራም ማምጫ
$schedule_query = "SELECT s.subject_name, s.day_of_week, s.start_time, s.end_time, t.first_name 
                   FROM schedules s
                   JOIN teachers t ON s.teacher_id = t.teacher_id
                   WHERE s.class_id = '$class_id'
                   ORDER BY FIELD(s.day_of_week, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), s.start_time";
$schedule_result = mysqli_query($conn, $schedule_query);
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>ተማሪ ዳሽቦርድ | SMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #1cc88a; --dark: #2c3e50; --bg: #f8f9fc; --accent: #4e73df; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; display: flex; }
        .sidebar { width: 260px; background: var(--dark); min-height: 100vh; color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 260px; flex: 1; padding: 30px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 25px; }
        h2 { font-size: 1.3rem; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; color: var(--dark); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fc; color: #555; }
        .profile-img { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 4px solid var(--primary); margin-bottom: 10px; }
        .nav-links { list-style: none; padding: 0; margin-top: 30px; }
        .nav-links li { padding: 12px 15px; border-radius: 8px; transition: 0.3s; }
        .nav-links a { color: white; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .btn-update { background: var(--accent); color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-update:hover { background: #2e59d9; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; margin-top: 5px; }
        label { font-size: 13px; color: #666; font-weight: 600; }
        .badge { background: #eef2f7; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>

    <nav class="sidebar">
        <div style="text-align:center;">
            <img src="<?php echo $user_img; ?>" class="profile-img" alt="Student">
            <h3 style="margin: 5px 0;"><?php echo $student_name; ?></h3>
            <span class="badge" style="background:var(--primary); color:white;">ID: <?php echo $student_id; ?></span>
        </div>
        <ul class="nav-links">
            <li><a href="#grades"><i class="fas fa-poll"></i> የእኔ ውጤቶች</a></li>
            <li><a href="#schedule"><i class="fas fa-calendar-alt"></i> መርሃ-ግብር</a></li>
            <li><a href="#profile"><i class="fas fa-user-edit"></i> ፕሮፋይል ማስተካከያ</a></li>
            <li><a href="logout.php" style="color:#ff6b6b;"><i class="fas fa-sign-out-alt"></i> ውጣ (Logout)</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <div id="grades" class="card">
            <h2><i class="fas fa-chart-line" style="color: var(--accent);"></i> የፈተና ውጤቶች</h2>
            <table>
                <thead><tr><th>ትምህርት</th><th>ውጤት</th><th>ቀን</th></tr></thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($grades)): ?>
                    <tr>
                        <td><?php echo $row['subject']; ?></td>
                        <td><strong style="color: var(--primary);"><?php echo $row['score']; ?>%</strong></td>
                        <td><?php echo $row['date_recorded']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div id="schedule" class="card">
            <h2><i class="fas fa-clock" style="color: #f6c23e;"></i> የሳምንቱ መርሃ-ግብር</h2>
            <table>
                <thead><tr><th>ቀን</th><th>ትምህርት</th><th>መምህር</th><th>ሰዓት</th></tr></thead>
                <tbody>
                    <?php while($s_row = mysqli_fetch_assoc($schedule_result)): ?>
                    <tr>
                        <td><span class="badge"><?php echo $s_row['day_of_week']; ?></span></td>
                        <td><strong><?php echo $s_row['subject_name']; ?></strong></td>
                        <td><?php echo $s_row['first_name']; ?></td>
                        <td><?php echo date("g:i A", strtotime($s_row['start_time'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div id="profile" class="card">
            <h2><i class="fas fa-user-cog" style="color: #36b9cc;"></i> ፕሮፋይል እና ሴኩሪቲ</h2>
            <form action="update_profile.php" method="POST" enctype="multipart/form-data">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
                    <div style="grid-column: span 2;">
                        <label>ፕሮፋይል ፎቶ</label>
                        <input type="file" name="profile_pic">
                    </div>
                    <div>
                        <label>Username (መለያ ስም)</label>
                        <input type="text" name="username" value="<?php echo $student_data['username']; ?>" required>
                    </div>
                    <div>
                        <label>አዲስ Password (ለመቀየር ካልፈለጉ ባዶ ይተውት)</label>
                        <input type="password" name="new_password" placeholder="********">
                    </div>
                    <div>
                        <label>ስልክ ቁጥር</label>
                        <input type="tel" name="phone" value="<?php echo $student_data['phone']; ?>">
                    </div>
                    <div>
                        <label>ኢሜይል</label>
                        <input type="email" name="email" value="<?php echo $student_data['email']; ?>">
                    </div>
                </div>
                <br>
                <button type="submit" name="update_all" class="btn-update">ሁሉንም መረጃ አሻሽል</button>
            </form>
        </div>
    </main>
</body>
</html>