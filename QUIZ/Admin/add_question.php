<?php
session_start();

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Question | QuizMaster</title>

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

.back-btn{
    text-decoration:none;
    color:white;
    background:#198754;
    padding:10px 18px;
    border-radius:6px;
    transition:.3s;
}

.back-btn:hover{
    background:#157347;
}

.container{
    width:90%;
    max-width:700px;
    margin:40px auto;
    background:white;
    padding:35px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.container h2{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:30px;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

.input-group input,
.input-group textarea,
.input-group select{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:15px;
    outline:none;
}

.input-group input:focus,
.input-group textarea:focus,
.input-group select:focus{
    border-color:#1e3a8a;
}

textarea{
    resize:vertical;
}

button{
    width:100%;
    padding:14px;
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

.container{
    width:95%;
    padding:25px;
}

}

</style>

</head>
<body>

<nav>

<div class="logo">
QuizMaster Admin
</div>

<a href="admin_logout.php" class="back-btn">
Logout
</a>

</nav>

<main>

<div class="container">

<h2>Add New Question</h2>

<form action="add_question_process.php" method="POST">

<div class="input-group">

<label>Question</label>

<textarea
name="question"
rows="4"
placeholder="Enter the question"
required></textarea>

</div>

<div class="input-group">

<label>Option 1</label>

<input
type="text"
name="option1"
placeholder="Enter option 1"
required>

</div>

<div class="input-group">

<label>Option 2</label>

<input
type="text"
name="option2"
placeholder="Enter option 2"
required>

</div>

<div class="input-group">

<label>Option 3</label>

<input
type="text"
name="option3"
placeholder="Enter option 3"
required>

</div>

<div class="input-group">

<label>Option 4</label>

<input
type="text"
name="option4"
placeholder="Enter option 4"
required>

</div>

<div class="input-group">

<label>Correct Answer</label>

<select name="correct_option" required>

<option value="">Select Correct Answer</option>

<option value="option1">Option 1</option>

<option value="option2">Option 2</option>

<option value="option3">Option 3</option>

<option value="option4">Option 4</option>

</select>

</div>

<button type="submit" name="add_question">

Add Question

</button>

</form>

</div>

</main>

<footer>

<p>
&copy; 2026 QuizMaster | Developed by Gita Kumari Pant
</p>

</footer>

</body>
</html>