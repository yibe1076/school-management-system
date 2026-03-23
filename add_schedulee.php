<?php
session_start();
include 'db_config.php';

// 1. አድሚን መሆኑን ማረጋገጥ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$msg = "";

// 2. ፕሮግራም ለማጥፋት (Delete)
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $delete_sql = "DELETE FROM schedules WHERE id = '$delete_id'";
    if (mysqli_query($conn, $delete_sql)) {
        $msg = "<div class='alert success'><i class='fas fa-trash'></i> ፕሮግራሙ በተሳካ ሁኔታ ተሰርዟል!</div>";
    } else {
        $msg = "<div class='alert danger'>ስህተት፡ ማጥፋት አልተቻለም።</div>";
    }
}

// 3. ፎርሙ ሲላክ (Submit ሲደረግ) መረጃውን መቀበል
if (isset($_POST['submit_schedule'])) {
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    $day = mysqli_real_escape_string($conn, $_POST['day']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $class_id = isset($_POST['class_id']) ? mysqli_real_escape_string($conn, $_POST['class_id']) : ''; 
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
    $room = mysqli_real_escape_string($conn, $_POST['room']);

    if (!empty($teacher_id) && !empty($class_id)) {
        $insert_sql = "INSERT INTO schedules (teacher_id, day_of_week, subject_name, class_id, start_time, end_time, room_number) 
                       VALUES ('$teacher_id', '$day', '$subject', '$class_id', '$start_time', '$end_time', '$room')";

        if (mysqli_query($conn, $insert_sql)) {
            $msg = "<div class='alert success'><i class='fas fa-check-circle'></i> ፕሮግራሙ በተሳካ ሁኔታ ተመዝግቧል!</div>";
        } else {
            $msg = "<div class='alert danger'><i class='fas fa-exclamation-triangle'></i> ስህተት፡ " . mysqli_error($conn) . "</div>";
        }
    } else {
        $msg = "<div class='alert danger'><i class='fas fa-info-circle'></i> እባክዎን መምህር እና ክፍል መምረጥዎን ያረጋግጡ!</div>";
    }
}

// ዳታዎችን ማምጫ
$teachers_query = mysqli_query($conn, "SELECT teacher_id, first_name, last_name FROM teachers ORDER BY first_name ASC");
$classes_query = mysqli_query($conn, "SELECT id, class_name, section FROM classes ORDER BY class_name ASC");
$all_schedules = mysqli_query($conn, "SELECT s.*, t.first_name, t.last_name, c.class_name FROM schedules s JOIN teachers t ON s.teacher_id = t.teacher_id JOIN classes c ON s.class_id = c.id ORDER BY s.id DESC LIMIT 15");
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>Schedule Management | Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #4e73df; --bg: #f8f9fc; --success: #1cc88a; --danger: #e74a3b; --warning: #f6c23e; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); padding: 20px; }
        .container { max-width: 1000px; margin: auto; }
        .form-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn-submit { background: var(--primary); color: white; border: none; padding: 12px; border-radius: 6px; cursor: pointer; width: 100%; font-weight: bold; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
        .success { background: #d1e7dd; color: #0f5132; }
        .danger { background: #f8d7da; color: #842029; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 10px rgba(0,0,0,0.05); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f1f3f9; color: #555; }
        .action-btns a { text-decoration: none; padding: 5px 10px; border-radius: 4px; font-size: 12px; margin-right: 5px; }
        .edit-btn { background: var(--warning); color: #333; }
        .del-btn { background: var(--danger); color: white; }
        .back-btn { text-decoration: none; color: var(--primary); font-weight: bold; display: inline-block; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <a href="admin_dashboard.php" class="back-btn"><i class="fas fa-arrow-left"></i> ወደ ዳሽቦርድ ተመለስ</a>
    
    <div class="form-card">
        <h2 style="text-align:center; margin-top:0;"><i class="fas fa-calendar-alt"></i> የክፍለ ጊዜ ፕሮግራም መመዝገቢያ</h2>
        <?php echo $msg; ?>
        
        <form method="POST">
            <div class="row">
                <div class="form-group">
                    <label>መምህር</label>
                    <select name="teacher_id" required>
                        <option value="">-- መምህር ይምረጡ --</option>
                        <?php while($t = mysqli_fetch_assoc($teachers_query)): ?>
                            <option value="<?php echo $t['teacher_id']; ?>"><?php echo $t['first_name']." ".$t['last_name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>ክፍል</label>
                    <select name="class_id" required>
                        <option value="">-- ክፍል ይምረጡ --</option>
                        <?php while($c = mysqli_fetch_assoc($classes_query)): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo $c['class_name']." (".$c['section'].")"; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>ቀን</label>
                    <select name="day" required>
                        <option value="Monday">Monday</option>
                        <option value="Tuesday">Tuesday</option>
                        <option value="Wednesday">Wednesday</option>
                        <option value="Thursday">Thursday</option>
                        <option value="Friday">Friday</option>
                        <option value="Saturday">Saturday</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>ትምህርት</label>
                    <input type="text" name="subject" placeholder="Physics/Maths" required>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label>መጀመሪያ ሰዓት</label>
                    <input type="time" name="start_time" required>
                </div>
                <div class="form-group">
                    <label>ማብቂያ ሰዓት</label>
                    <input type="time" name="end_time" required>
                </div>
            </div>

            <div class="form-group">
                <label>ክፍል ቁጥር (Room)</label>
                <input type="text" name="room" placeholder="B-10" required>
            </div>

            <button type="submit" name="submit_schedule" class="btn-submit">ፕሮግራም መዝግብ</button>
        </form>
    </div>

    <h3><i class="fas fa-list"></i> የተመዘገቡ ፕሮግራሞች</h3>
    <table>
        <thead>
            <tr>
                <th>መምህር</th>
                <th>ክፍል</th>
                <th>ትምህርት</th>
                <th>ቀን / ሰዓት</th>
                <th>ክፍል ቁጥር</th>
                <th>እርምጃ</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($all_schedules)): ?>
            <tr>
                <td><?php echo $row['first_name']." ".$row['last_name']; ?></td>
                <td><?php echo $row['class_name']; ?></td>
                <td><?php echo $row['subject_name']; ?></td>
                <td><?php echo $row['day_of_week']." (".$row['start_time']." - ".$row['end_time'].")"; ?></td>
                <td><?php echo $row['room_number']; ?></td>
                <td class="action-btns">
                    <a href="edit_schedule.php?id=<?php echo $row['id']; ?>" class="edit-btn"><i class="fas fa-edit"></i> አርም</a>
                    <a href="add_schedulee.php?delete_id=<?php echo $row['id']; ?>" class="del-btn" onclick="return confirm('እርግጠኛ ነህ ይጥፋ?')"><i class="fas fa-trash"></i> አጥፋ</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>