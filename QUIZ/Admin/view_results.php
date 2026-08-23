<?php
session_start();
include("../Configuration/db.php");

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all quiz results with user details
$sql = "SELECT
            results.id,
            users.fullname,
            users.email,
            results.total_questions,
            results.correct_answers,
            results.wrong_answers,
            results.quiz_date
        FROM results
        INNER JOIN users
        ON results.user_id = users.id
        ORDER BY results.quiz_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>View Results | QuizMaster</title>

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
    min-height:100vh;
    display:flex;
    flex-direction:column;
}
main{
    flex:1;
}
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

nav a{
    color:white;
    text-decoration:none;
    font-weight:500;
}

.container{
    width:95%;
    max-width:1300px;
    margin:40px auto;
}

.container h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:25px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

table th{
    background:#1e3a8a;
    color:white;
    padding:15px;
}

table td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

tr:hover{
    background:#f2f2f2;
}

.back{
    display:inline-block;
    margin-top:25px;
    background:#1e3a8a;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:6px;
}

.back:hover{
    background:#16307a;
}

footer{
    background:#1e3a8a;
    color:white;
    text-align:center;
    padding:18px;
    margin-top:auto;
}

@media(max-width:900px){

table{
    display:block;
    overflow-x:auto;
    white-space:nowrap;
}

}

</style>

</head>

<body>

<nav>

<div class="logo">
QuizMaster Admin
</div>

<a href="admin_logout.php">
Logout
</a>

</nav>

<main>

<div class="container">

<h2>User Quiz Results</h2>

<table>

<tr>

<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Total</th>
<th>Correct</th>
<th>Wrong</th>
<th>Quiz Date</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['fullname']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo $row['total_questions']; ?></td>

<td><?php echo $row['correct_answers']; ?></td>

<td><?php echo $row['wrong_answers']; ?></td>

<td><?php echo $row['quiz_date']; ?></td>

</tr>

<?php
}

}else{

?>

<tr>

<td colspan="7">
No quiz results found.
</td>

</tr>

<?php
}
?>

</table>

<a class="back" href="admin_dashboard.php">
← Back to Dashboard
</a>

</div>

</main>

<footer>

<p>
&copy; 2026 QuizMaster | Developed by Gita Kumari Pant
</p>

</footer>

</body>
</html>