<?php
require 'db.php';
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION["user_id"];
$res = $conn->query("SELECT name, balance FROM users WHERE id = $user_id");
$user = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title><link rel="stylesheet" href="styles.css"></head>
<body>
<header><h1>Welcome, <?php echo $user['name']; ?>!</h1></header>
<nav>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="deposit.php">Deposit</a></li>
        <li><a href="withdraw.php">Withdraw</a></li>
        <li><a href="balance.php">Balance</a></li>
        <li><a href="history.php">History</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
<main>
    <section class="form-card">
        <h2>Balance: ₹<?php echo number_format($user['balance'], 2); ?></h2>
    </section>
</main>
</body>
</html>