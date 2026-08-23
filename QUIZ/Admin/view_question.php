<?php
session_start();
include("../Configuration/db.php");

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch all questions
$sql = "SELECT * FROM questions ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Questions | QuizMaster</title>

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


/* Navbar */

nav{
    background:#1e3a8a;
    color:#fff;
    padding:15px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:28px;
    font-weight:bold;
}

nav a{
    color:white;
    text-decoration:none;
}
main{
    flex:1;
}

/* Container */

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

/* Table */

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

/* Buttons */

.action-buttons{
    display:flex;
    justify-content:center;
    gap:10px;
}

.edit{
    background:#28a745;
    color:white;
    text-decoration:none;
    padding:8px 15px;
    border-radius:5px;
    transition:0.3s;
}

.edit:hover{
    background:#218838;
}

.delete{
    background:#dc3545;
    color:white;
    text-decoration:none;
    padding:8px 15px;
    border-radius:5px;
    transition:0.3s;
}

.delete:hover{
    background:#bb2d3b;
}

.back{
    display:inline-block;
    margin-top:25px;
    background:#1e3a8a;
    color:white;
    text-decoration:none;
    padding:12px 22px;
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

<h2>All Quiz Questions</h2>

<table>

<tr>

<th>ID</th>
<th>Question</th>
<th>Option 1</th>
<th>Option 2</th>
<th>Option 3</th>
<th>Option 4</th>
<th>Correct Option</th>
<th>Action</th>

</tr>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['question']); ?></td>

<td><?php echo htmlspecialchars($row['option1']); ?></td>

<td><?php echo htmlspecialchars($row['option2']); ?></td>

<td><?php echo htmlspecialchars($row['option3']); ?></td>

<td><?php echo htmlspecialchars($row['option4']); ?></td>

<td><?php echo htmlspecialchars($row['correct_option']); ?></td>

<td>

<div class="action-buttons">

<a href="edit_question.php?id=<?php echo $row['id']; ?>" class="edit">
    Edit
</a>

<a href="delete_question.php?id=<?php echo $row['id']; ?>"
class="delete"
onclick="return confirm('Are you sure you want to delete this question?');">
    Delete
</a>

</div>

</td>
</tr>

<?php
}

}else{

?>

<tr>

<td colspan="8">
No Questions Found.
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