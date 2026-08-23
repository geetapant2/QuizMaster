<?php
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to Admin Login Page
header("Location: admin_login.php");
exit();
?>