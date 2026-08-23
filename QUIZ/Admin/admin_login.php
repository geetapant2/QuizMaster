<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | QuizMaster</title>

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
    width:400px;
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

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:6px;
    background:#1e3a8a;
    color:white;
    font-size:17px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#16307a;
}

.register-link{
    text-align:center;
    margin-top:18px;
}

.register-link a{
    color:#1e3a8a;
    text-decoration:none;
    font-weight:600;
}

.register-link a:hover{
    text-decoration:underline;
}

@media(max-width:450px){

.container{
    width:90%;
    padding:25px;
}

}

</style>

</head>
<body>

<div class="container">

<h2>Administrator Login</h2>

<form action="admin_login_process.php" method="POST">

<div class="input-group">
<label>Email Address</label>
<input
type="email"
name="email"
placeholder="Enter your email"
required>
</div>

<div class="input-group">
<label>Password</label>
<input
type="password"
name="password"
placeholder="Enter your password"
required>
</div>

<button type="submit" name="login">
Login
</button>

<div class="register-link">

Don't have an admin account?

<a href="admin_register.php">
Register
</a>

</div>

</form>

</div>

</body>
</html>