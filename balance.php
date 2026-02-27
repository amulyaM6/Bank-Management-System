<?php
require 'db.php';
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION["user_id"];
$res = $conn->query("SELECT balance FROM users WHERE id = $user_id");
$bal = $res->fetch_assoc()["balance"];
?>
<!DOCTYPE html>
<html>
<head><title>Balance</title><link rel="stylesheet" href="styles.css"></head>
<body>
<section class="form-card">
    <h2>Your Current Balance:</h2>
    <p style="font-size: 24px;">₹<?php echo number_format($bal, 2); ?></p>
</section>
</body>
</html>