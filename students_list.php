<?php
session_start();
include 'db_config.php';
// ተማሪዎችን ከዳታቤዝ ማውጣት
$query = "SELECT s.*, c.class_name FROM students s LEFT JOIN classes c ON s.class_id = c.id";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head><title>Students List</title></head>
<body>
    <h2>የተማሪዎች ዝርዝር</h2>
    <a href="admin_dashboard.php">ወደ ዳሽቦርድ ተመለስ</a>
    <table border="1">
        <tr><th>ID</th><th>ስም</th><th>ክፍል</th></tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['student_id']; ?></td>
            <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
            <td><?php echo $row['class_name'] ?? 'ያልተመደበ'; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>