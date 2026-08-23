<?php
session_start();

include("../Configuration/db.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];

// Get admin information
$sql = "SELECT * FROM admin WHERE id='$admin_id'";
$result = mysqli_query($conn, $sql);

$admin = mysqli_fetch_assoc($result);

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Update Profile | QuizMaster</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f4f7fc;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:420px;
    background:#fff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,.15);
}

.container h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:25px;
}

.input-group{
    margin-bottom:18px;
}

.input-group label{
    display:block;
    margin-bottom:6px;
    font-weight:500;
}

.input-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    outline:none;
    font-size:15px;
}

.input-group input:focus{
    border-color:#1e3a8a;
}

small{
    color:#666;
    display:block;
    margin-top:5px;
    font-size:12px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:#1e3a8a;
    color:white;
    font-size:17px;
    cursor:pointer;
}

button:hover{
    background:#16307a;
}

</style>

</head>

<body>

<div class="container">

<h2>Update Admin Profile</h2>

<form action="update_admin_process.php" method="POST">


<div class="input-group">

<label>Full Name</label>

<input
    type="text"
    name="fullname"
    value="<?php echo htmlspecialchars($admin['fullname']); ?>"
    required>

</div>


<div class="input-group">

<label>Email Address</label>

<input
    type="email"
    name="email"
    value="<?php echo htmlspecialchars($admin['email']); ?>"
    required>

</div>


<div class="input-group">

<label>New Password</label>

<input
    type="password"
    name="password"
    placeholder="Leave blank to keep current password">

<small>
Leave blank if you don't want to change your password.
</small>

</div>


<div class="input-group">

<label>Confirm Password</label>

<input
    type="password"
    name="confirm_password"
    placeholder="Confirm new password">

</div>


<button type="submit" name="update">
Update Profile
</button>


</form>

</div>

</body>

</html>