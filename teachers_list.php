<?php
include 'db_config.php'; // የዳታቤዝ ግንኙነት ፋይል

// መምህራንን ከዳታቤዝ ማውጣት
$sql = "SELECT * FROM teachers ORDER BY teacher_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>የመምህራን ዝርዝር | Teacher List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3498db; color: white; }
        tr:hover { background-color: #f1f1f1; }
        .btn-back { display: inline-block; margin-bottom: 15px; text-decoration: none; color: #3498db; font-weight: bold; }
        .no-data { text-align: center; padding: 20px; color: #e74c3c; }
    </style>
</head>
<body>

<div class="container">
    <a href="admin_dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> ወደ ዳሽቦርድ ተመለስ</a>
    
    <h2><i class="fas fa-chalkboard-teacher"></i> የመምህራን ዝርዝር (Teacher List)</h2>

    <table>
        <thead>
            <tr>
                <th>መለያ (ID)</th>
                <th>ሙሉ ስም</th>
                <th>ኢሜይል</th>
                <th>ስልክ</th>
                <th>የተመረቁበት ዘርፍ (Subject)</th>
                <th>የተመዘገበበት ቀን</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row['teacher_id'] . "</td>";
                    echo "<td>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['phone'] . "</td>";
                    echo "<td>" . $row['subject'] . "</td>";
                    echo "<td>" . $row['created_at'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='no-data'>ምንም የተመዘገበ መምህር የለም!</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>