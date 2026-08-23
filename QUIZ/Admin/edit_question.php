<?php
session_start();
include("../Configuration/db.php");

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check if id exists
if (!isset($_GET['id'])) {
    header("Location: view_question.php");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM questions WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0){
    echo "<script>
            alert('Question not found!');
            window.location='view_question.php';
          </script>";
    exit();
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Question | QuizMaster</title>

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
}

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

nav a{
color:white;
text-decoration:none;
}

.container{
width:600px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.15);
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

.input-group textarea{
resize:none;
height:120px;
}

button{
width:100%;
padding:13px;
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
display:block;
text-align:center;
margin-top:20px;
color:#1e3a8a;
text-decoration:none;
font-weight:bold;
}

.back:hover{
text-decoration:underline;
}

footer{
background:#1e3a8a;
color:white;
text-align:center;
padding:18px;
margin-top:40px;
}

@media(max-width:700px){

.container{
width:90%;
}

}

</style>

</head>

<body>

<nav>

<div class="logo">
QuizMaster Admin
</div>

<a href="view_question.php">
Back
</a>

</nav>

<div class="container">

<h2>Edit Question</h2>

<form action="edit_question_process.php" method="POST">

<input type="hidden" name="id"
value="<?php echo $row['id']; ?>">

<div class="input-group">

<label>Question</label>

<textarea name="question" required><?php echo htmlspecialchars($row['question']); ?></textarea>

</div>

<div class="input-group">

<label>Option 1</label>

<input type="text"
name="option1"
value="<?php echo htmlspecialchars($row['option1']); ?>"
required>

</div>

<div class="input-group">

<label>Option 2</label>

<input type="text"
name="option2"
value="<?php echo htmlspecialchars($row['option2']); ?>"
required>

</div>
<div class="input-group">

<label>Option 3</label>

<input type="text"
name="option3"
value="<?php echo htmlspecialchars($row['option3']); ?>"
required>

</div>

<div class="input-group">

<label>Option 4</label>

<input type="text"
name="option4"
value="<?php echo htmlspecialchars($row['option4']); ?>"
required>

</div>

<div class="input-group">

<label>Correct Option</label>

<select name="correct_option" required>

<option value="option1"
<?php if($row['correct_option']=="option1") echo "selected"; ?>>
Option 1
</option>

<option value="option2"
<?php if($row['correct_option']=="option2") echo "selected"; ?>>
Option 2
</option>

<option value="option3"
<?php if($row['correct_option']=="option3") echo "selected"; ?>>
Option 3
</option>

<option value="option4"
<?php if($row['correct_option']=="option4") echo "selected"; ?>>
Option 4
</option>

</select>

</div>
<button type="submit" name="update">
    Update Question
</button>



</form>

<a class="back" href="view_question.php">
← Back to Questions
</a>

</div>

<footer>

<p>
&copy; 2026 QuizMaster | Developed by Gita Kumari Pant
</p>

</footer>

</body>
</html>