<?php
include 'db_config.php';
session_start();

// ሁሉንም ክፍያዎች ከተማሪ ስም ጋር ማውጣት
$report_query = "SELECT f.*, s.first_name, s.last_name 
                 FROM fees f 
                 JOIN students s ON f.student_id = s.student_id 
                 ORDER BY f.payment_date DESC";
$report_result = mysqli_query($conn, $report_query);
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>የክፍያ ሪፖርት</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f8f9fc; padding: 30px; }
        .report-container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #4e73df; color: white; }
        tr:hover { background: #f1f1f1; }
        .print-btn { background: #36b9cc; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>

<div class="report-container">
    <h2><i class="fas fa-file-invoice-dollar"></i> የክፍያ ዝርዝር ሪፖርት</h2>
    <div style="margin-bottom: 20px;">
        <a href="admin_dashboard.php" class="print-btn" style="background: #858796;">ወደ ዳሽቦርድ</a>
        <button onclick="window.print()" class="print-btn"><i class="fas fa-print"></i> ሪፖርቱን አትም (Print)</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ቀን</th>
                <th>ተማሪ</th>
                <th>የተከፈለው ወር</th>
                <th>መጠን (ETB)</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($report_result)): ?>
            <tr>
                <td><?php echo $row['payment_date']; ?></td>
                <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
                <td><?php echo $row['month_paid_for']; ?></td>
                <td><strong><?php echo number_format($row['amount'], 2); ?></strong></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>