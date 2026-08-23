<?php
session_start();

// Database Connection
include("../Configuration/db.php");

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Data
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if email exists
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        // Verify Password
        if (password_verify($password, $user['password'])) {

            // Create Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];

            echo "<script>
                    alert('Login Successful!');
                    window.location='dashboard.php';
                  </script>";

        } else {

            echo "<script>
                    alert('Incorrect Password!');
                    window.location='login.php';
                  </script>";

        }

    } else {

        echo "<script>
                alert('Email not found!');
                window.location='login.php';
              </script>";

    }

} else {

    header("Location: login.php");
    exit();

}

mysqli_close($conn);
?>