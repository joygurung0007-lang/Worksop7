<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: /Workshop_7/login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    background-color: <?= $theme === 'dark' ? '#000' : '#fff' ?>;
    color: <?= $theme === 'dark' ? '#fff' : '#000' ?>;
}
</style>
</head>
<body>

<h2>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h2>

<nav>
    <a href="/Workshop_7/dashboard.php">Dashboard</a> |
    <a href="/Workshop_7/preference.php">Change Theme</a> |
    <a href="/Workshop_7/logout.php">Logout</a>
</nav>

</body>
</html>