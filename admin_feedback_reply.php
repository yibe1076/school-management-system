<?php
// አድሚኑ መልስ ሲሰጥ (Reply button ሲጫን)
if (isset($_POST['submit_reply'])) {
    $feedback_id = $_POST['feedback_id'];
    $reply_message = mysqli_real_escape_string($conn, $_POST['admin_reply']);
    $today = date("Y-m-d H:i:s");

    $update_query = "UPDATE feedbacks SET 
                     admin_reply = '$reply_message', 
                     reply_date = '$today', 
                     status = 'replied' 
                     WHERE id = '$feedback_id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('መልስዎ ተልኳል!');</script>";
    }
}
?>