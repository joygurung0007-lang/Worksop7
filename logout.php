<?php
session_start();
session_destroy();

// Redirect to login page using absolute path
header("Location: /Workshop_7/login.php");
exit;
?>