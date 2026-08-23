<?php
session_start();

// Database Connection
include("../Configuration/db.php");

// Check if form is submitted
if(isset($_POST['login'])){

    // Get form data
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Check if email exists
    $sql = "SELECT * FROM admin WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $admin = mysqli_fetch_assoc($result);

        // Verify password
        if(password_verify($password, $admin['password'])){

            // Create Admin Session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['fullname'];
            $_SESSION['admin_email'] = $admin['email'];

            echo "<script>
                    alert('Admin Login Successful!');
                    window.location='admin_dashboard.php';
                  </script>";

        }else{

            echo "<script>
                    alert('Incorrect Password!');
                    window.location='admin_login.php';
                  </script>";

        }

    }else{

        echo "<script>
                alert('Email not found!');
                window.location='admin_login.php';
              </script>";

    }

}else{

    header("Location: admin_login.php");
    exit();

}

mysqli_close($conn);
?>