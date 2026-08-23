<?php
session_start();

include("../Configuration/db.php");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data
$sql = "SELECT * FROM users WHERE id='$user_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    // This fetches the user data as an associative array
    $user = mysqli_fetch_assoc($result); 
} else {
    echo "User not found!";
    exit();
}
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
    width:450px;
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
    font-size:15px;
    outline:none;
}

.input-group input:focus{
    border-color:#1e3a8a;
}

button{
    width:100%;
    padding:12px;
    background:#1e3a8a;
    color:white;
    border:none;
    border-radius:6px;
    font-size:17px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#16307a;
}

.back{
    text-align:center;
    margin-top:15px;
}

.back a{
    color:#1e3a8a;
    text-decoration:none;
    font-weight:600;
}

.back a:hover{
    text-decoration:underline;
}

@media(max-width:500px){

    .container{
        width:90%;
        padding:25px;
    }

}

</style>

</head>
<body>

<div class="container">

<h2>Update Profile</h2>

<form action="update_process.php" method="POST">

    <div class="input-group">
        <label>Full Name</label>
        <input type="text" name="fullname"
        value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
    </div>

    <div class="input-group">
        <label>Address</label>
        <input type="text" name="address"
        value="<?php echo htmlspecialchars($user['address']); ?>" required>
    </div>

    <div class="input-group">
        <label>Contact Number</label>
        <input type="tel" name="contact"
        value="<?php echo htmlspecialchars($user['contact']); ?>" required>
    </div>

    <div class="input-group">
        <label>Email</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($user['email']); ?>" required>
    </div>

    <div class="input-group">
        <label>New Password</label>
        <input type="password" name="password"
        placeholder="Change password">
    </div>

    <div class="input-group">
        <label>Confirm Password</label>
        <input type="password" name="confirm_password"
        placeholder="Confirm new password">
    </div>

    <button type="submit" name="update">
        Update Profile
    </button>

</form>

<div class="back">
    <a href="dashboard.php">← Back to Dashboard</a>
</div>

</div>

</body>
</html>