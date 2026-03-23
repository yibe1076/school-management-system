<?php
session_start();
include 'db_config.php';

// 1. አድሚን መሆኑን ማረጋገጥ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ID መቀበል
if (!isset($_GET['id'])) {
    header("Location: add_schedulee.php");
    exit();
}
$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. መረጃው ሲላክ (Update ሲደረግ)
if (isset($_POST['update_schedule'])) {
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    $class_id = mysqli_real_escape_string($conn, $_POST['class_id']);
    $day = mysqli_real_escape_string($conn, $_POST['day']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $start_time = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_time = mysqli_real_escape_string($conn, $_POST['end_time']);
    $room = mysqli_real_escape_string($conn, $_POST['room']);

    $update_sql = "UPDATE schedules SET 
                    teacher_id='$teacher_id', 
                    class_id='$class_id', 
                    day_of_week='$day', 
                    subject_name='$subject', 
                    start_time='$start_time', 
                    end_time='$end_time', 
                    room_number='$room' 
                   WHERE id='$id'";
    
    if (mysqli_query($conn, $update_sql)) {
        header("Location: add_schedulee.php?msg=updated");
        exit();
    }
}

// 3. ነባር መረጃዎችን ማምጫ
$fetch_sql = "SELECT * FROM schedules WHERE id = '$id'";
$result = mysqli_query($conn, $fetch_sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("መረጃው አልተገኘም!");
}

$teachers_query = mysqli_query($conn, "SELECT teacher_id, first_name, last_name FROM teachers");
$classes_query = mysqli_query($conn, "SELECT id, class_name, section FROM classes");
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>ፕሮግራም ማስተካከያ</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fc; display: flex; justify-content: center; padding: 20px; }
        .edit-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h3 { text-align: center; color: #4e73df; margin-bottom: 20px; }
        label { display: block; margin-top: 12px; font-weight: 600; font-size: 14px; color: #333; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn-update { background: #4e73df; color: white; border: none; padding: 14px; width: 100%; border-radius: 8px; cursor: pointer; margin-top: 25px; font-size: 16px; font-weight: bold; }
        .btn-update:hover { background: #2e59d9; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #888; font-size: 14px; }
    </style>
</head>
<body>

<div class="edit-card">
    <h3><i class="fas fa-edit"></i> ፕሮግራም ማስተካከያ</h3>
    <form method="POST">
        
        <label><i class="fas fa-user-tie"></i> መምህር ቀይር</label>
        <select name="teacher_id" required>
            <?php while($t = mysqli_fetch_assoc($teachers_query)): ?>
                <option value="<?php echo $t['teacher_id']; ?>" <?php echo ($t['teacher_id'] == $data['teacher_id']) ? 'selected' : ''; ?>>
                    <?php echo $t['first_name'] . " " . $t['last_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label><i class="fas fa-school"></i> ክፍል ቀይር</label>
        <select name="class_id" required>
            <?php while($c = mysqli_fetch_assoc($classes_query)): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo ($c['id'] == $data['class_id']) ? 'selected' : ''; ?>>
                    <?php echo $c['class_name'] . " (" . $c['section'] . ")"; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label><i class="fas fa-calendar-day"></i> ቀን</label>
        <select name="day">
            <?php 
            $days = ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
            foreach($days as $d): ?>
                <option value="<?php echo $d; ?>" <?php echo ($d == $data['day_of_week']) ? 'selected' : ''; ?>><?php echo $d; ?></option>
            <?php endforeach; ?>
        </select>

        <label><i class="fas fa-book"></i> ትምህርት</label>
        <input type="text" name="subject" value="<?php echo htmlspecialchars($data['subject_name']); ?>" required>

        <div class="row">
            <div>
                <label><i class="fas fa-clock"></i> መጀመሪያ ሰዓት</label>
                <input type="time" name="start_time" value="<?php echo $data['start_time']; ?>" required>
            </div>
            <div>
                <label><i class="fas fa-history"></i> ማብቂያ ሰዓት</label>
                <input type="time" name="end_time" value="<?php echo $data['end_time']; ?>" required>
            </div>
        </div>

        <label><i class="fas fa-door-open"></i> ክፍል ቁጥር (Room)</label>
        <input type="text" name="room" value="<?php echo htmlspecialchars($data['room_number']); ?>" required>

        <button type="submit" name="update_schedule" class="btn-update">መረጃውን አድስ (Update)</button>
        <a href="add_schedulee.php" class="back-link"><i class="fas fa-arrow-left"></i> ሳይቀይሩ ይመለሱ</a>
    </form>
</div>

</body>
</html>