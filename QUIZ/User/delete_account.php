<?php
session_start();

include("../Configuration/db.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Delete user's results first
$sql1 = "DELETE FROM results WHERE user_id='$user_id'";

if (mysqli_query($conn, $sql1)) {

    // Delete user account
    $sql2 = "DELETE FROM users WHERE id='$user_id'";

    if (mysqli_query($conn, $sql2)) {

        // Destroy session
        session_unset();
        session_destroy();

        echo "<script>
                alert('Account deleted successfully!');
                window.location='login.php';
              </script>";

    } else {

        echo "<script>
                alert('Failed to delete account!');
                window.history.back();
              </script>";
    }

} else {

    echo "<script>
            alert('Failed to delete quiz results!');
            window.history.back();
          </script>";
}

mysqli_close($conn);
?>