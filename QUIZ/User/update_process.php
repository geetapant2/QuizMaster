<?php
session_start();

// Database Connection
include("../Configuration/db.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check form submission
if(isset($_POST['update'])){

    $fullname = trim($_POST['fullname']);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if email already exists for another user
    $check = "SELECT * FROM users WHERE email='$email' AND id != '$user_id'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){

        echo "<script>
                alert('Email already exists!');
                window.history.back();
              </script>";
        exit();
    }

    // If password is empty, don't change it
    if(empty($password)){

        $sql = "UPDATE users SET
                fullname='$fullname',
                address='$address',
                contact='$contact',
                email='$email'
                WHERE id='$user_id'";

    }else{

        // Passwords must match
        if($password != $confirm_password){

            echo "<script>
                    alert('Passwords do not match!');
                    window.history.back();
                  </script>";
            exit();
        }

        // Strong Password Validation
        if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password)){

            echo "<script>
                    alert('Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number and one special character.');
                    window.history.back();
                  </script>";
            exit();
        }

        // Hash Password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "UPDATE users SET
                fullname='$fullname',
                address='$address',
                contact='$contact',
                email='$email',
                password='$hashedPassword'
                WHERE id='$user_id'";
    }

    if(mysqli_query($conn, $sql)){

        // Update Session
        $_SESSION['fullname'] = $fullname;
        $_SESSION['email'] = $email;

        echo "<script>
                alert('Profile Updated Successfully!');
                window.location='dashboard.php';
              </script>";

    }else{

        echo "<script>
                alert('Update Failed!');
                window.history.back();
              </script>";

    }

}

mysqli_close($conn);

?>