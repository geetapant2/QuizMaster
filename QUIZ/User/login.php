<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login | QuizMaster</title>

    <!-- Google Font -->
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

        .login-container{
            width:400px;
            background:#fff;
            padding:35px;
            border-radius:12px;
            box-shadow:0 8px 20px rgba(0,0,0,0.15);
        }

        .login-container h2{
            text-align:center;
            color:#1e3a8a;
            margin-bottom:25px;
        }

        .input-group{
            margin-bottom:20px;
        }

        .input-group label{
            display:block;
            margin-bottom:8px;
            font-weight:500;
            color:#333;
        }

        .input-group input{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:6px;
            font-size:15px;
            outline:none;
            transition:0.3s;
        }

        .input-group input:focus{
            border-color:#1e3a8a;
        }

        .login-btn{
            width:100%;
            padding:12px;
            border:none;
            border-radius:6px;
            background:#1e3a8a;
            color:#fff;
            font-size:17px;
            cursor:pointer;
            transition:0.3s;
        }

        .login-btn:hover{
            background:#16307a;
        }

        .register-link{
            text-align:center;
            margin-top:20px;
            font-size:15px;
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

            .login-container{
                width:90%;
                padding:25px;
            }

        }

    </style>

</head>
<body>

<div class="login-container">

    <h2>User Login</h2>

    <form action="login_process.php" method="POST">

        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>

       <button type="submit" name="submit" class="login-btn">Login</button>

        <div class="register-link">
            Don't have an account?
            <a href="registration.php">Register</a>
        </div>

    </form>

</div>

</body>
</html>