<?php
require 'db.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $pass);
    $stmt->execute();
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="styles.css"></head>
<body><form method="POST" class="form-card">
    <h2>Create Account</h2>
    <input name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Register</button>
</form></body></html>