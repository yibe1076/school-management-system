<?php
session_start();
include 'db_config.php';

// Security: Admin ብቻ እንዲገባ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// መረጃው ሲላክ (Save Schedule)
if (isset($_POST['save_schedule'])) {
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    $day = mysqli_real_escape_string($conn, $_POST['day']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
    $room = mysqli_real_escape_string($conn, $_POST['room']);

    $sql = "INSERT INTO schedules (teacher_id, day_of_week, subject_name, class_name, start_time, end_time, room_number) 
            VALUES ('$teacher_id', '$day', '$subject', '$class', '$start_time', '$end_time', '$room')";

    if (mysqli_query($conn, $sql)) {
        $message = "<div class='alert success'>ፕሮግራሙ በስኬት ተመዝግቧል!</div>";
    } else {
        $message = "<div class='alert danger'>ስህተት አጋጥሟል፡ " . mysqli_error($conn) . "</div>";
    }
}

// የመምህራን ዝርዝር ለማምጣት
$teachers_query = mysqli_query($conn, "SELECT id, CONCAT(first_name, ' ', last_name) as name FROM teachers");
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>ፕሮግራም መመዝገቢያ | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; padding: 40px; }
        .container { max-width: 600px; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin: auto; }
        h2 { color: #2c3e50; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #555; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-save { width: 100%; background: #4e73df; color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; font-size: 16px; margin-top: 10px; transition: 0.3s; }
        .btn-save:hover { background: #2e59d9; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
        .success { background: #d4edda; color: #155724; }
        .danger { background: #f8d7da; color: #721c24; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #4e73df; }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fas fa-calendar-plus"></i> የክፍለ ጊዜ ፕሮግራም መመዝገቢያ</h2>
    
    <?php echo $message; ?>

    <form method="POST">
        <div class="form-group">
            <label>መምህር ይምረጡ</label>
            <select name="teacher_id" required>
                <option value="">-- መምህር ይምረጡ --</option>
                <?php while($t = mysqli_fetch_assoc($teachers_query)): ?>
                    <option value="<?php echo $t['id']; ?>"><?php echo $t['name']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>ቀን</label>
            <select name="day" required>
                <option value="Monday">ሰኞ (Monday)</option>
                <option value="Tuesday">ማክሰኞ (Tuesday)</option>
                <option value="Wednesday">ረቡዕ (Wednesday)</option>
                <option value="Thursday">ሐሙስ (Thursday)</option>
                <option value="Friday">አርብ (Friday)</option>
                <option value="Saturday">ቅዳሜ (Saturday)</option>
            </select>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label>ትምህርት</label>
                <input type="text" name="subject" placeholder="ምሳሌ፡ Physics" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>ክፍል</label>
                <input type="text" name="class" placeholder="ምሳሌ፡ Grade 12" required>
            </div>
        </div>

        <div style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label>መጀመሪያ ሰዓት</label>
                <input type="time" name="start_time" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>ማብቂያ ሰዓት</label>
                <input type="time" name="end_time" required>
            </div>
        </div>

        <div class="form-group">
            <label>ክፍል ቁጥር (Room)</label>
            <input type="text" name="room" placeholder="ምሳሌ፡ B-10">
        </div>

        <button type="submit" name="save_schedule" class="btn-save">
            <i class="fas fa-save"></i> ፕሮግራም መዝግብ
        </button>
    </form>

    <a href="admin_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> ወደ ዳሽቦርድ ተመለስ</a>
</div>

</body>
</html>