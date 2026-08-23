<?php
// Include database connection
include("../Configuration/db.php");

// Check if form is submitted
if(isset($_POST['submit'])){

    // Get form data(trim() function le extra spaces haru lai remove garxa)
    $fullname = trim($_POST['fullname']);
    $contact = trim($_POST['contact']);
    $address = trim($_POST['address']);
    $email = trim($_POST['email']);
  $password = $_POST['password'];
//check password strength(preg_match() function le password ko pattern  match garxa)
if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/', $password)) {
    echo "<script>
            alert('Password must be at least 8 characters long and contain one uppercase letter, one lowercase letter, one number, and one special character.');
            window.history.back();
          </script>";
    exit();
}
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if($password != $confirm_password){
        echo "<script>
                alert('Password do not match!');
                window.history.back();
              </script>";
        exit();
    }

    // Check if email already exists
    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $checkEmail);

    if(mysqli_num_rows($result) > 0){
        echo "<script>
                alert('Email already exists!');
                window.history.back();
              </script>";
        exit();
    }

    // Encrypt password(password_hash ley plain text password ko hash garera database ma store garxa jasley user ko password lai secure banauxa)

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert data
    $sql = "INSERT INTO users(fullname, contact, address, email, password)
            VALUES('$fullname', '$contact', '$address', '$email', '$hashedPassword')";

    if(mysqli_query($conn, $sql)){
        echo "<script>
                alert('Registration Successful!');
                window.location='login.php';
              </script>";
    }else{
        echo "<script>
                alert('Registration Failed!');
                window.history.back();
              </script>";
    }

}else{
    header("Location: registration.php");
}

mysqli_close($conn);
?>