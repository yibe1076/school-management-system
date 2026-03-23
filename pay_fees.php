<?php
include 'db_config.php';
session_start();

$show_receipt = false;
$receipt_data = [];

// ክፍያ ለመመዝገብ (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['pay_now'])) {
    $s_id = mysqli_real_escape_string($conn, $_POST['student_id']);
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $month = mysqli_real_escape_string($conn, $_POST['month']);
    $p_date = date('Y-m-d H:i:s');

    $sql = "INSERT INTO fees (student_id, amount, payment_date, month_paid_for) 
            VALUES ('$s_id', '$amount', '$p_date', '$month')";

    if (mysqli_query($conn, $sql)) {
        $show_receipt = true;
        // ለደረሰኝ የተማሪውን ስም ማውጣት
        $name_q = mysqli_query($conn, "SELECT first_name, last_name FROM students WHERE student_id='$s_id'");
        $s_info = mysqli_fetch_assoc($name_q);
        
        $receipt_data = [
            'name' => ($s_info['first_name'] ?? 'ያልታወቀ') . " " . ($s_info['last_name'] ?? ''),
            'id' => $s_id,
            'amount' => $amount,
            'month' => $month,
            'date' => $p_date
        ];
    } else {
        echo "<script>alert('ስህተት ተፈጥሯል: " . mysqli_error($conn) . "');</script>";
    }
}

// የተማሪዎች ዝርዝር ለ Dropdown
$students_query = "SELECT student_id, first_name, last_name FROM students";
$students_result = mysqli_query($conn, $students_query);
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <title>የተማሪዎች ክፍያ መቀበያ</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 40px; margin: 0; }
        .pay-box { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; text-align: center; margin-bottom: 25px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #555; }
        select, input { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; font-size: 16px; box-sizing: border-box; }
        .btn-pay { width: 100%; padding: 15px; background: #1cc88a; color: white; border: none; border-radius: 8px; font-size: 18px; cursor: pointer; transition: 0.3s; font-weight: bold; }
        .btn-pay:hover { background: #17a673; }
        .btn-print { background: #36b9cc; margin-top: 10px; }
        .btn-print:hover { background: #2a96a5; }
        .back-link { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #4e73df; font-weight: bold; }
        
        .success-msg { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb; }

        /* ለደረሰኝ ብቻ የሚሆን የፕሪንት ዲዛይን */
        #receipt-section { display: none; }

        @media print {
            body * { visibility: hidden; }
            #receipt-section, #receipt-section * { visibility: visible; }
            #receipt-section { 
                display: block; 
                position: absolute; 
                left: 0; top: 0; 
                width: 100%; 
                padding: 40px;
                border: 2px dashed #333;
                background: white;
            }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="pay-box no-print">
    <?php if ($show_receipt): ?>
        <div class="success-msg">
            <i class="fas fa-check-circle"></i> ክፍያው በተሳካ ሁኔታ ተመዝግቧል!<br>
            <button onclick="window.print()" class="btn-pay btn-print">
                <i class="fas fa-print"></i> ደረሰኝ አትም (Print Receipt)
            </button>
            <a href="pay_fees.php" class="back-link">ተመለስ / አዲስ ክፍያ</a>
        </div>
    <?php else: ?>
        <h2><i class="fas fa-money-bill-wave"></i> ክፍያ መቀበያ</h2>
        <form action="pay_fees.php" method="POST">
            
            <label>ተማሪ ይምረጡ</label>
            <select name="student_id" required>
                <option value="">-- ተማሪ ይምረጡ --</option>
                <?php while($row = mysqli_fetch_assoc($students_result)): ?>
                    <option value="<?php echo $row['student_id']; ?>">
                        <?php echo $row['first_name'] . " " . $row['last_name']; ?> (ID: <?php echo $row['student_id']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>የብር መጠን (ETB)</label>
            <input type="number" name="amount" placeholder="ምሳሌ፡ 1500" required>

            <label>የክፍያ ወር</label>
            <select name="month" required>
                <option value="መስከረም">መስከረም</option>
                <option value="ጥቅምት">ጥቅምት</option>
                <option value="ህዳር">ህዳር</option>
                <option value="ታህሳስ">ታህሳስ</option>
                <option value="ጥር">ጥር</option>
                <option value="የካቲት">የካቲት</option>
                <option value="መጋቢት">መጋቢት</option>
                <option value="ሚያዝያ">ሚያዝያ</option>
                <option value="ግንቦት">ግንቦት</option>
                <option value="ሰኔ">ሰኔ</option>
            </select>

            <button type="submit" name="pay_now" class="btn-pay">ክፍያ መዝግብ</button>
        </form>
        <a href="admin_dashboard.php" class="back-link">ወደ ዳሽቦርድ ተመለስ</a>
    <?php endif; ?>
</div>

<?php if ($show_receipt): ?>
<div id="receipt-section">
    <div style="text-align: center; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 20px;">
        <h1 style="margin: 0; color: #2c3e50;">የኢትዮጵያ ትምህርት ቤት (SMS)</h1>
        <p style="margin: 5px 0;">አድራሻ፡ አዲስ አበባ፣ ኢትዮጵያ</p>
        <h3 style="text-transform: uppercase; letter-spacing: 2px; border: 1px solid #000; display: inline-block; padding: 5px 15px;">የክፍያ ማረጋገጫ ደረሰኝ</h3>
    </div>
    
    <div style="line-height: 2; font-size: 18px;">
        <p><strong>ቀን፡</strong> <?php echo $receipt_data['date']; ?></p>
        <p><strong>የተማሪ ስም፡</strong> <?php echo $receipt_data['name']; ?></p>
        <p><strong>መለያ ቁጥር (ID)፡</strong> <?php echo $receipt_data['id']; ?></p>
        <p><strong>የተከፈለበት ወር፡</strong> <?php echo $receipt_data['month']; ?></p>
        
        <div style="margin-top: 20px; padding: 15px; background: #f9f9f9; border: 1px solid #ddd;">
            <h2 style="margin: 0; text-align: right;">ጠቅላላ ክፍያ፡ <?php echo number_format($receipt_data['amount'], 2); ?> ETB</h2>
        </div>
    </div>

    <div style="margin-top: 60px; display: flex; justify-content: space-between;">
        <div style="text-align: center;">
            <p>____________________</p>
            <p>የገንዘብ ያዥ ፊርማ</p>
        </div>
        <div style="text-align: center;">
            <p>____________________</p>
            <p>የትምህርት ቤቱ ማህተም</p>
        </div>
    </div>
    
    <div style="margin-top: 40px; text-align: center; font-style: italic; color: #777; font-size: 14px; border-top: 1px solid #eee; padding-top: 10px;">
        ስለከፈሉ እናመሰግናለን! ትምህርት የትውልድ መሰረት ነው።
    </div>
</div>
<?php endif; ?>

</body>
</html>