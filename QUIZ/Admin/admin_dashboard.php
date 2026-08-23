<?php
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

$adminName = $_SESSION['admin_name'];
$adminEmail = $_SESSION['admin_email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | QuizMaster</title>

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

/* Navbar */

nav{
    background:#1e3a8a;
    color:white;
    padding:15px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:28px;
    font-weight:bold;
}

.logout-btn{
    text-decoration:none;
    color:white;
    background:#dc3545;
    padding:10px 18px;
    border-radius:6px;
    transition:.3s;
}

.logout-btn:hover{
    background:#b02a37;
}

/* Container */

.container{
    width:90%;
    max-width:1100px;
    margin:40px auto;
}

/* Welcome */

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

/* Profile */

.profile{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
    margin-bottom:30px;
}

.profile h3{
    color:#1e3a8a;
    margin-bottom:20px;
}

.profile p{
    margin:10px 0;
    font-size:17px;
}

/* Dashboard */

.dashboard{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.card{
    background:white;
    border-radius:10px;
    padding:25px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.card h3{
    color:#1e3a8a;
    margin-bottom:15px;
}

.card p{
    color:#555;
    margin-bottom:20px;
}

.card a{
    display:inline-block;
    text-decoration:none;
    background:#1e3a8a;
    color:white;
    padding:12px 20px;
    border-radius:6px;
    transition:.3s;
}

.card a:hover{
    background:#16307a;
}

/* Footer */

footer{
    background:#1e3a8a;
    color:white;
    text-align:center;
    padding:18px;
    margin-top:auto;
}

@media(max-width:768px){

nav{
    flex-direction:column;
    gap:15px;
}

.welcome{
    text-align:center;
}

}

</style>

</head>

<body>

<nav>

<div class="logo">
QuizMaster Admin
</div>

<a href="admin_logout.php" class="logout-btn">
Logout
</a>

</nav>

<main>

<div class="container">

<div class="welcome">

<h2>
Welcome,
<?php echo htmlspecialchars($adminName); ?> 👋
</h2>

<p>
Manage your MCQ Quiz System from this dashboard.
</p>

</div>

<div class="profile">

<h3>Administrator Information</h3>

<p>
<strong>Name :</strong>
<?php echo htmlspecialchars($adminName); ?>
</p>

<p>
<strong>Email :</strong>
<?php echo htmlspecialchars($adminEmail); ?>
</p>

</div>

<div class="dashboard">
    <div class="card">
       <h3>Update Profile</h3>
       <p>Update your personal information and password.</p>
       <a href="update_admin.php">Update Profile</a>
    </div>

<div class="card">

<h3>Add Questions</h3>

<p>
Create new quiz questions with four options and one correct answer.
</p>

<a href="add_question.php">
Add Question
</a>

</div>

<div class="card">

<h3>View Questions</h3>

<p>
View all quiz questions available in the system.
</p>

<a href="view_question.php">
View Questions
</a>

</div>
<div class="card">
    <h3>Delete Profile</h3>
    <p>Permanently delete your admin profile and all associated data.</p>
    <a href="delete_admin.php" onclick="return confirm('Are you sure you want to delete your profile?')">Delete Profile</a>
</div>


<div class="card">

<h3>View Results</h3>

<p>
Check all users' quiz results and scores.
</p>

<a href="view_results.php">
View Results
</a>

</div>

</div>

</div>

</main>

<footer>

<p>
&copy; 2026 QuizMaster | Developed by Gita Kumari Pant
</p>

</footer>

</body>
</html>