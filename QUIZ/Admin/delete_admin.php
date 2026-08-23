<?php
session_start();

// Database Connection
include("../Configuration/db.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Delete the logged-in admin account
$sql = "DELETE FROM admin WHERE id='$admin_id'";

if (mysqli_query($conn, $sql)) {

    // Destroy session
    session_unset();
    session_destroy();

    echo "<script>
            alert('Admin account deleted successfully!');
            window.location='admin_login.php';
          </script>";

} else {

    echo "<script>
            alert('Failed to delete admin account!');
            window.history.back();
          </script>";
}

mysqli_close($conn);
?>