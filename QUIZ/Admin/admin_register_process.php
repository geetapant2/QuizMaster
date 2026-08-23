<?php
session_start();

// Database Connection
include("../Configuration/db.php");

// Check if form is submitted
if(isset($_POST['register'])){

    // Get form data
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if($password != $confirm_password){

        echo "<script>
                alert('Password and Confirm Password do not match!');
                window.history.back();
              </script>";
        exit();
    }

    // Password Validation
    if(!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password)){

        echo "<script>
                alert('Password must contain at least 8 characters, one uppercase letter, one lowercase letter, one number and one special character.');
                window.history.back();
              </script>";
        exit();
    }

    // Check if email already exists
    $check = "SELECT * FROM admin WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0){

        echo "<script>
                alert('Email already exists!');
                window.history.back();
              </script>";
        exit();
    }

    // Hash Password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert Admin
    $sql = "INSERT INTO admin(fullname,email,password)
            VALUES('$fullname','$email','$hashedPassword')";

    if(mysqli_query($conn,$sql)){

        echo "<script>
                alert('Admin Registration Successful!');
                window.location='admin_login.php';
              </script>";

    }else{

        echo "<script>
                alert('Registration Failed!');
                window.history.back();
              </script>";

    }

}else{

    header('Location: admin_register.php');
    exit();

}

mysqli_close($conn);
?>