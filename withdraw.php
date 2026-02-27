<?php
require 'db.php';
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $amount = floatval($_POST["amount"]);
    $user_id = $_SESSION["user_id"];
    $res = $conn->query("SELECT balance FROM users WHERE id = $user_id");
    $bal = $res->fetch_assoc()["balance"];
    if ($amount > 0 && $amount <= $bal) {
        $conn->query("UPDATE users SET balance = balance - $amount WHERE id = $user_id");
        $conn->query("INSERT INTO transactions (user_id, type, amount) VALUES ($user_id, 'withdraw', $amount)");
    }
    header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Withdraw</title><link rel="stylesheet" href="styles.css"></head>
<body>
<form method="POST" class="form-card">
    <h2>Withdraw Funds</h2>
    <input type="number" step="0.01" name="amount" placeholder="Amount" required>
    <button type="submit">Withdraw</button>
</form>
</body>
</html>