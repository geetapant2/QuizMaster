<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['fullname'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard | QuizMaster</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#f4f7fc;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

/* Makes footer stay at bottom */
main{
    flex:1;
}

/* navbar */

nav{
    background:#1e3a8a;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 8%;
}

.logo{
    font-size:28px;
    font-weight:bold;
}

.logout-btn{
    text-decoration:none;
    background:#dc3545;
    color:white;
    padding:10px 20px;
    border-radius:6px;
    transition:0.3s;
}

.logout-btn:hover{
    background:#b02a37;
}

/* container*/

.container{
    width:90%;
    max-width:1000px;
    margin:40px auto;
}



.welcome{
    background:#1e3a8a;
    color:white;
    padding:30px;
    border-radius:10px;
    margin-bottom:30px;
}

.welcome h2{
    margin-bottom:10px;
}

.welcome p{
    font-size:16px;
}


.card{
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card h3{
    color:#1e3a8a;
    margin-bottom:20px;
}

.card p{
    font-size:17px;
    margin:12px 0;
}

/* buttons */

.buttons{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-top:30px;
}

.buttons a{
    text-decoration:none;
    background:#1e3a8a;
    color:white;
    padding:12px 25px;
    border-radius:6px;
    transition:0.3s;
}

.buttons a:hover{
    background:#16307a;
}

/* footer */

footer{
    background:#1e3a8a;
    color:white;
    text-align:center;
    padding:18px;
    margin-top:auto;
}

footer p{
    font-size:15px;
}



@media(max-width:768px){

    nav{
        flex-direction:column;
        gap:15px;
    }

    .container{
        width:95%;
    }

    .buttons{
        flex-direction:column;
    }

    .buttons a{
        text-align:center;
    }

    .welcome h2{
        font-size:24px;
    }

    .card{
        padding:20px;
    }

}

</style>

</head>

<body>



<nav>

    <div class="logo">
        QuizMaster
    </div>

    <a href="logout.php" class="logout-btn">
        Logout
    </a>

</nav>



<main>

<div class="container">


    <div class="welcome">

        <h2>
            Welcome,
            <?php echo htmlspecialchars($name); ?> 👋
        </h2>

        <p>
            Welcome to the QuizMaster Dashboard.
        </p>

    </div>

   

    <div class="card">

        <h3>Your Profile</h3>

        <p>
            <strong>Name :</strong>
            <?php echo htmlspecialchars($name); ?>
        </p>

        <p>
            <strong>Email :</strong>
            <?php echo htmlspecialchars($email); ?>
        </p>

        <div class="buttons">

            <a href="start_quiz.php">
                Start Quiz
            </a>

            <a href="update.php">
                Update Profile
            </a>

           
           <a href="delete_account.php"
           onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
          Delete Account
          </a>

        </div>

    </div>

</div>

</main>

<!-- footer -->

<footer>

    <p>
        &copy; @ 2026 QuizMaster | All Rights Reserved
    </p>

</footer>

</body>
</html>