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

// Check form submission
if (isset($_POST['update'])) {

    // Get form data
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];


    // Check if email already exists for another admin
    $check = "SELECT * FROM admin 
              WHERE email='$email' 
              AND id != '$admin_id'";

    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {

        echo "<script>
                alert('Email already exists!');
                window.history.back();
              </script>";
        exit();
    }


    // If password is empty, don't change it
    if (empty($password)) {

        $sql = "UPDATE admin SET
                fullname='$fullname',
                email='$email'
                WHERE id='$admin_id'";

    } 
    
    else {

        // Check if passwords match
        if ($password != $confirm_password) {

            echo "<script>
                    alert('Password and Confirm Password do not match!');
                    window.history.back();
                  </script>";
            exit();
        }


        // Strong password validation
        if (!preg_match(
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/',
            $password
        )) {

            echo "<script>
                    alert('Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number and one special character.');
                    window.history.back();
                  </script>";
            exit();
        }


        // Hash new password
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );


        // Update profile and password
        $sql = "UPDATE admin SET
                fullname='$fullname',
                email='$email',
                password='$hashedPassword'
                WHERE id='$admin_id'";
    }


    // Execute update
    if (mysqli_query($conn, $sql)) {

        // Update session
        $_SESSION['admin_name'] = $fullname;
        $_SESSION['admin_email'] = $email;

        echo "<script>
                alert('Profile Updated Successfully!');
                window.location='admin_dashboard.php';
              </script>";

    } 
    
    else {

        echo "<script>
                alert('Profile Update Failed!');
                window.history.back();
              </script>";
    }

}

mysqli_close($conn);

?>