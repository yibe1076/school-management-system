<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_config.php';

// --- 1. ምላሽ ለመላክ (Handling Admin Reply) ---
if (isset($_POST['submit_reply'])) {
    $feedback_id = mysqli_real_escape_string($conn, $_POST['feedback_id']);
    $admin_reply = mysqli_real_escape_string($conn, $_POST['admin_reply']);
    $reply_date = date("Y-m-d H:i:s");

    $update_query = "UPDATE feedbacks SET 
                     admin_reply = '$admin_reply', 
                     reply_date = '$reply_date', 
                     status = 'replied' 
                     WHERE id = '$feedback_id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('ምላሽዎ ተልኳል!'); window.location.href='admin_dashboard.php';</script>";
    }
}

// --- 2. መረጃዎችን መቁጠር (Live Stats) ---
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM students"))['total'] ?? 0;
$total_teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM teachers"))['total'] ?? 0;
$total_classes  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM classes"))['total'] ?? 0;
$pending_feedbacks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM feedbacks WHERE status = 'pending'"))['total'] ?? 0;

// --- 3. የፋይናንስ ሪፖርት (Reports) ---
$today = date('Y-m-d');
$this_month = date('Y-m');

$total_fees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM fees"))['total'] ?? 0;
$today_fees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM fees WHERE DATE(payment_date) = '$today'"))['total'] ?? 0;
$month_fees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM fees WHERE payment_date LIKE '$this_month%'"))['total'] ?? 0;

// --- 4. የቅርብ ጊዜ ተማሪዎች ---
$recent_students = mysqli_query($conn, "SELECT s.student_id, s.first_name, s.last_name, c.class_name 
                          FROM students s 
                          LEFT JOIN classes c ON s.class_id = c.id 
                          ORDER BY s.student_id DESC LIMIT 5");

// --- 5. የመልዕክቶች Query ---
$feedback_sql = "SELECT f.*, 
                 CONCAT(p.first_name, ' ', p.last_name) AS p_name, 
                 s.first_name AS s_name
                 FROM feedbacks f 
                 JOIN parents p ON f.parent_id = p.parent_id 
                 LEFT JOIN students s ON p.student_id = s.student_id 
                 WHERE f.status = 'pending'
                 ORDER BY f.id DESC";
$feedbacks_query = mysqli_query($conn, $feedback_sql);
?>

<!DOCTYPE html>
<html lang="am">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SMS Ethiopia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary: #4e73df; --success: #1cc88a; --info: #36b9cc; --warning: #f6c23e; --danger: #e74a3b; --dark: #2c3e50; --light: #f8f9fc; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--light); display: flex; }
        
        .sidebar { width: 260px; background: var(--dark); min-height: 100vh; color: white; position: fixed; }
        .sidebar-header { padding: 20px; text-align: center; background: rgba(0,0,0,0.2); }
        .nav-links { list-style: none; padding: 10px; }
        .nav-links a { color: #bdc3c7; text-decoration: none; padding: 12px 15px; display: flex; align-items: center; gap: 12px; border-radius: 8px; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { background: var(--primary); color: white; }
        .section-label { padding: 15px 15px 5px; font-size: 0.7rem; text-transform: uppercase; color: #7f8c8d; }

        .main-content { margin-left: 260px; flex: 1; padding: 25px; width: calc(100% - 260px); }
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: white; padding: 15px 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        
        /* Stats Grid with Clickable Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-link { text-decoration: none; color: inherit; display: block; }
        .stat-card { background: white; padding: 20px; border-radius: 12px; border-left: 5px solid var(--primary); box-shadow: 0 4px 12px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; transition: transform 0.2s, box-shadow 0.2s; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .stat-card i { font-size: 2rem; opacity: 0.2; }
        .stat-card p { margin: 0; color: #888; font-size: 0.85rem; font-weight: 600; }
        .stat-card h3 { margin: 10px 0 0; font-size: 1.4rem; color: #333; }
        
        .content-grid { display: grid; grid-template-columns: 1.5fr 1fr; gap: 25px; margin-bottom: 25px; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; font-size: 0.85rem; }
        
        .reply-input { flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .reply-btn { background: var(--success); color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        .logout-btn { background: var(--danger); color: white; padding: 8px 18px; border-radius: 6px; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header"><h2>SMS ADMIN</h2></div>
        <ul class="nav-links">
            <li><a href="admin_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <div class="section-label">ተማሪዎች</div>
            <li><a href="registration.php"><i class="fas fa-user-plus"></i> አዲስ ምዝገባ</a></li>
            <li><a href="students_list.php"><i class="fas fa-users"></i> ዝርዝር</a></li>
            <div class="section-label">ፋይናንስ</div>
            <li><a href="pay_fees.php"><i class="fas fa-wallet"></i> ክፍያ መቀበያ</a></li>
            <li><a href="fee_report.php"><i class="fas fa-file-invoice-dollar"></i> ሪፖርት</a></li>
            <div class="section-label">ሲስተም</div>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> ውጣ</a></li>
            <li><a href="add_schedulee.php"><i class="fas fa-calendar-plus"></i> ፕሮግራም ማውጫ</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <header>
            <div>ሰላም፣ <strong>Admin</strong> 👋</div>
            <a href="logout.php" class="logout-btn">መውጫ</a>
        </header>

        <div class="stats-grid">
            <a href="students_list.php" class="stat-link">
                <div class="stat-card" style="border-left-color: var(--primary);">
                    <div><p>ጠቅላላ ተማሪዎች</p><h3><?php echo $total_students; ?></h3></div>
                    <i class="fas fa-user-graduate"></i>
                </div>
            </a>
            <a href="fee_report.php?filter=today" class="stat-link">
                <div class="stat-card" style="border-left-color: var(--success);">
                    <div><p>የዛሬ ገቢ</p><h3><?php echo number_format($today_fees, 2); ?> ETB</h3></div>
                    <i class="fas fa-calendar-day"></i>
                </div>
            </a>
            <a href="fee_report.php" class="stat-link">
                <div class="stat-card" style="border-left-color: var(--warning);">
                    <div><p>ጠቅላላ ገቢ</p><h3><?php echo number_format($total_fees, 2); ?> ETB</h3></div>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </a>
            <a href="#feedback-section" class="stat-link">
                <div class="stat-card" style="border-left-color: var(--danger);">
                    <div><p>ያልተመለሱ</p><h3><?php echo $pending_feedbacks; ?></h3></div>
                    <i class="fas fa-exclamation-circle"></i>
                </div>
            </a>
        </div>

        <div id="feedback-section" class="card" style="margin-bottom: 25px;">
            <h3><i class="fas fa-comments" style="color:var(--info);"></i> የወላጆች አስተያየት</h3>
            <table>
                <thead>
                    <tr><th>ወላጅ</th><th>ተማሪ</th><th>መልዕክት</th><th>ምላሽ</th></tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($feedbacks_query) > 0): ?>
                        <?php while($fb = mysqli_fetch_assoc($feedbacks_query)): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($fb['p_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($fb['s_name']); ?></td>
                            <td><small><?php echo htmlspecialchars($fb['message']); ?></small></td>
                            <td>
                                <form method="POST" style="display: flex; gap: 5px;">
                                    <input type="hidden" name="feedback_id" value="<?php echo $fb['id']; ?>">
                                    <input type="text" name="admin_reply" placeholder="ምላሽ..." required class="reply-input">
                                    <button type="submit" name="submit_reply" class="reply-btn">ላክ</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center; color:#999;">ምንም አዲስ መልዕክት የለም።</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="content-grid">
            <div class="card">
                <h3><i class="fas fa-clock"></i> በቅርብ የተመዘገቡ</h3>
                <table>
                    <thead><tr><th>ስም</th><th>ክፍል</th></tr></thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($recent_students)): ?>
                        <tr>
                            <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
                            <td><?php echo $row['class_name'] ?? 'ያልተመደበ'; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <div class="card" style="background: #f8f9fc;">
                <h3><i class="fas fa-tools"></i> ሲስተም Settings</h3>
                <ul style="list-style: none; padding: 0; font-size: 0.85rem; color: #666;">
                    <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color:var(--success);"></i> ዳታቤዝ፡ ተገናኝቷል</li>
                    <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color:var(--success);"></i> ፋይናንስ ዓምድ፡ ተስተካክሏል</li>
                    <li style="margin-top: 15px;"><a href="settings.php" style="text-decoration:none; color:var(--primary); font-weight:bold;">ሁሉንም Settings ቀይር →</a></li>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>