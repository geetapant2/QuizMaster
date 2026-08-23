

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration | QuizMaster</title>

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
            height:100vh;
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

        .login-link{
            text-align:center;
            margin-top:18px;
        }

        .login-link a{
            color:#1e3a8a;
            text-decoration:none;
            font-weight:600;
        }

        .login-link a:hover{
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

    <h2>User Registration</h2>

    <form action="registration_process.php" method="POST">

        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="fullname" placeholder="Enter your full name" required>
        </div>

         <div class="input-group">
        <label>Address</label>
        <input type="text" name="address" placeholder="Enter your address" required>
       </div>


         <div class="input-group">
        <label>Contact Number</label>
        <input type="tel" name="contact" placeholder="9XXXXXXXXX" pattern="[0-9]{10}" required>
       </div>
    
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>

       <div class="input-group">
    <label>Password</label>
    <input type="password"
           name="password"
           placeholder="Create Password"
           pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
           title="Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character."
           required>
   </div>

       <div class="input-group">
    <label>Confirm Password</label>
    <input type="password"
           name="confirm_password"
           placeholder="Confirm Password"
           required>
  </div>

        <button type="submit" name="submit">Register</button>

        <div class="login-link">
            Already have an account?
            <a href="login.php">Login</a>
        </div>

    </form>

</div>

</body>
</html>