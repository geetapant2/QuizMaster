<?php
session_start();
include("../Configuration/db.php");
// Check user login

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Check quiz submission

if(!isset($_POST['answer'])){
    header("Location: start_quiz.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$answers = $_POST['answer'];
// Calculate total questions and correct answers
$totalQuestions = 0;
$correctAnswers = 0;
// Loop through each answer and check if it's correct
foreach($answers as $question_id => $selectedOption){

//this makes sure that the question_id is an integer to prevent SQL injection
    $question_id = (int)$question_id;

    
    $sql = "SELECT * FROM questions WHERE id='$question_id'";
    $result = mysqli_query($conn,$sql);

//check if the question exists in the database
    if(mysqli_num_rows($result) > 0){


//fetch the question from the database in associative array format
        $row = mysqli_fetch_assoc($result);

//increment the total questions counter
        $totalQuestions++;


//get the correct option for the question from the database
        $correctOption = $row['correct_option'];


//compare the selected option with the correct option and increment the correct answers counter if they match
        if($selectedOption == $correctOption){
            $correctAnswers++;

        }
    }
}
// Calculate wrong answers
$wrongAnswers = $totalQuestions - $correctAnswers;

// Store result in database
$insert = "INSERT INTO results

(user_id,total_questions,correct_answers,wrong_answers)

VALUES

('$user_id','$totalQuestions','$correctAnswers','$wrongAnswers')";

mysqli_query($conn,$insert);

?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz Result | QuizMaster</title>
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

flex-direction:column;

min-height:100vh;

}



main{

flex:1;

}



nav{

background:#1e3a8a;

padding:15px 8%;

display:flex;

justify-content:space-between;

align-items:center;

}



.logo{

color:white;

font-size:28px;

font-weight:bold;

}



nav a{

color:white;

text-decoration:none;

font-size:17px;

}



.container{

width:90%;

max-width:600px;

margin:50px auto;

}



h1{

text-align:center;

color:#1e3a8a;

margin-bottom:30px;

}
.summary{

background:#1e3a8a;

color:white;

padding:30px;

border-radius:10px;

text-align:center;

box-shadow:0 5px 15px rgba(0,0,0,.15);

}



.summary p{

font-size:18px;

margin:15px 0;

}



.btn{

display:inline-block;

margin:20px 10px 0;

padding:12px 25px;

background:white;

color:#1e3a8a;

text-decoration:none;

border-radius:6px;

font-weight:bold;

transition:.3s;

}



.btn:hover{

background:#e9ecef;

}



footer{

background:#1e3a8a;

color:white;

text-align:center;

padding:18px;

margin-top:auto;

}

</style>

</head>

<body>

<nav>

<div class="logo">

QuizMaster

</div>

<a href="dashboard.php">

Dashboard

</a>

</nav>

<main>

<div class="container">

<h1>Quiz Result</h1>

<div class="summary">

<h2>Your Quiz Summary</h2>

<br>

<p>

<strong>Total Questions :</strong>

<?php echo $totalQuestions; ?>

</p>

<p>

<strong>Correct Answers :</strong>

<?php echo $correctAnswers; ?>

</p>

<p>

<strong>Wrong Answers :</strong>

<?php echo $wrongAnswers; ?>

</p>

<br>

<a href="start_quiz.php" class="btn">

Try Again

</a>

<a href="dashboard.php" class="btn">

Dashboard

</a>

</div>

</div>

</main>

<footer>

<p>

&copy;@ 2026 QuizMaster | All Rights Reserved

</p>

</footer>

</body>

</html>

<?php

mysqli_close($conn);

?>