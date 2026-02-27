<?php
require 'db.php';
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION["user_id"];
$res = $conn->query("SELECT type, amount, created_at FROM transactions WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Transaction History</title><link rel="stylesheet" href="styles.css"></head>
<body>
<section class="form-card">
    <h2>Transaction History</h2>
    <table>
        <tr><th>Type</th><th>Amount</th><th>Date</th></tr>
        <?php while ($row = $res->fetch_assoc()) { ?>
            <tr>
                <td><?php echo ucfirst($row['type']); ?></td>
                <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
        <?php } ?>
    </table>
</section>
</body>
</html>
