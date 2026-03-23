<?php
session_start();
include 'db_config.php';

// መምህር መሆኑን ማረጋገጥ
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'teacher') {
    header("Location: login.php");
    exit();    
}

$teacher_id = $_SESSION['user_id'];
$msg = "";

// 1. ውጤት ሲላክ (Submit)
if (isset($_POST['save_results'])) {
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $exam_type = $_POST['exam_type'];
    $total_marks = $_POST['total_marks'];

    foreach ($_POST['marks'] as $student_id => $mark) {
        $mark = mysqli_real_escape_string($conn, $mark);
        if ($mark !== "") { // ባዶ ካልሆነ ብቻ መዝግብ
            $insert_query = "INSERT INTO results (student_id, teacher_id, subject_name, marks_obtained, total_marks, exam_type) 
                             VALUES ('$student_id', '$teacher_id', '$subject', '$mark', '$total_marks', '$exam_type')";
            mysqli_query($conn, $insert_query);
        }
    }
    $msg = "<div class='alert success'>ውጤቶች በተሳካ ሁኔታ ተመዝግበዋል!</div>";
}

// 2. መምህሩ የሚያስተምራቸውን ክፍሎች ማምጫ
$classes_query = mysqli_query($conn, "SELECT DISTINCT c.id, c.class_name, c.section 
                                      FROM schedules s 
                                      JOIN classes c ON s.class_id = c.id 
                                      WHERE s.teacher_id = '$teacher_id'");

// 3. ክፍል ከተመረጠ በኋላ ተማሪዎችን ማምጫ
$students = [];
$selected_class = "";
if (isset($_GET['class_id'])) {
    $selected_class = $_GET['class_id'];
    $students_query = mysqli_query($conn, "SELECT student_id, first_name, last_name FROM students WHERE class_id = '$selected_class'");
    while ($row = mysqli_fetch_assoc($students_query)) {
        $students[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>የተማሪዎች ውጤት መመዝገቢያ</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #4e73df; --bg: #f8f9fc; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); padding: 20px; }
        .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f1f3f9; }
        .btn-save { background: #1cc88a; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 20px; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
        .success { background: #d1e7dd; color: #0f5132; }
    </style>
</head>
<body>

<div class="container">
    <h2><i class="fas fa-edit"></i> የተማሪዎች ውጤት መመዝገቢያ</h2>
    <?php echo $msg; ?>

    <form method="GET" action="">
        <div class="form-group">
            <label>ክፍል ይምረጡ</label>
            <select name="class_id" onchange="this.form.submit()">
                <option value="">-- ክፍል ይምረጡ --</option>
                <?php while($c = mysqli_fetch_assoc($classes_query)): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo ($selected_class == $c['id']) ? 'selected' : ''; ?>>
                        <?php echo $c['class_name'] . " (" . $c['section'] . ")"; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
    </form>

    <?php if (!empty($students)): ?>
    <form method="POST">
        <div class="row" style="display: flex; gap: 15px;">
            <div class="form-group" style="flex: 1;">
                <label>ትምህርት</label>
                <input type="text" name="subject" placeholder="ለምሳሌ፡ Physics" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>የፈተና አይነት</label>
                <select name="exam_type">
                    <option value="Quiz">Quiz (ኩዊዝ)</option>
                    <option value="Mid-Exam">Mid-Exam (የግማሽ አመት)</option>
                    <option value="Final-Exam">Final-Exam (የአመት መዝጊያ)</option>
                    <option value="Assignment">Assignment (ስራ)</option>
                </select>
            </div>
            <div class="form-group" style="width: 100px;">
                <label>ከስንት (Total)</label>
                <input type="number" name="total_marks" value="100" required>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>የተማሪ ስም</th>
                    <th>ውጤት (Marks)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                <tr>
                    <td><?php echo $student['first_name'] . " " . $student['last_name']; ?></td>
                    <td>
                        <input type="number" step="0.01" name="marks[<?php echo $student['student_id']; ?>]" placeholder="ውጤት አስገባ">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" name="save_results" class="btn-save"><i class="fas fa-save"></i> ውጤቶችን መዝግብ</button>
    </form>
    <?php endif; ?>

    <a href="teacher_dashboard.php" style="display: block; text-align: center; margin-top: 20px; color: #888;">ወደ ዳሽቦርድ ተመለስ</a>
</div>

</body>
</html>