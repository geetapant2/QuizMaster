<?php
session_start();
include("../Configuration/db.php");

// Check login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Get all questions
$sql="SELECT * FROM questions ORDER BY id ASC";
$result=mysqli_query($conn,$sql);

// Count total questions
$totalQuestions=mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Start Quiz | QuizMaster</title>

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
font-size:17px;
}


.container{
width:90%;
max-width:800px;
margin:40px auto;
}


.quiz-title{
text-align:center;
color:#1e3a8a;
margin-bottom:20px;
}


.progress{
text-align:center;
font-size:18px;
font-weight:bold;
margin-bottom:20px;
color:#444;
}


.question-box{
display:none;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}


.question-box.active{
display:block;
}


.question-box h3{
color:#1e3a8a;
margin-bottom:15px;
}


.question-box p{
font-size:18px;
margin-bottom:20px;
}


.option{
padding:15px;
margin:10px 0;
border:2px solid #ddd;
border-radius:8px;
cursor:pointer;
transition:.3s;
}


.option:hover{
background:#f5f5f5;
}


.option input{
margin-right:10px;
}


.correct{
background:#d4edda;
border-color:#28a745;
color:#155724;
font-weight:bold;
}


.wrong{
background:#f8d7da;
border-color:#dc3545;
color:#721c24;
font-weight:bold;
}


.buttons{
display:flex;
justify-content:space-between;
margin-top:25px;
}


button{
padding:12px 30px;
border:none;
border-radius:6px;
background:#1e3a8a;
color:white;
font-size:16px;
cursor:pointer;
}


button:hover{
background:#16307a;
}


button:disabled{
background:#999;
cursor:not-allowed;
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

<a href="logout.php">
Logout
</a>
</nav>

<main>

<div class="container">
<h2 class="quiz-title">
MCQ Quiz
</h2>
<!-- //this is the progress bar that shows the current question number and total questions -->
<div class="progress">
Question
<span id="currentQuestion">1</span>
of
<?php echo $totalQuestions; ?>
</div>

<form action="submit_quiz.php" method="POST">

<?php
//yo loop le sabai questions lai display garxa one by one 
$questionNo = 1;
while($row = mysqli_fetch_assoc($result))
{

?>
<!-- //yasle ek patak ma ek question display garxa and next button click garda next question display hunxa (first question ko option select garda next button enable hunxa) -->
<div class="question-box <?php if($questionNo==1) echo 'active'; ?>">
    <!-- //yasle question number display garxa -->
<h3>
Question <?php echo $questionNo; ?>
</h3>
<!-- //yasle question display garxa -->
<p>
<?php echo htmlspecialchars($row['question']); ?>
</p>
<!-- //yasle option display garxa (data-option ley)-->
 <!-- //data-correct ley correct option ko value store garxa (option1, option2, option3, option4) --> 
<div class="option"
data-option="option1"
data-correct="<?php echo $row['correct_option']; ?>">

<!-- //yasle option1 ko radio button display garxa and onclick event ma checkAnswer function call hunxa -->
 <!-- //name="answer[.........]" ley question id ko basis ma answer store garxa (array ko form ma)   yasley kun answer kun question ma parxa vanne batauxa-->
<label>
<input type="radio"
name="answer[<?php echo $row['id']; ?>]"    
value="option1"
onclick="checkAnswer(this)">
<?php echo htmlspecialchars($row['option1']); ?>
</label>

</div>
<div class="option"
data-option="option2"
data-correct="<?php echo $row['correct_option']; ?>">

<label>
<input type="radio"
name="answer[<?php echo $row['id']; ?>]"
value="option2"
onclick="checkAnswer(this)">
<?php echo htmlspecialchars($row['option2']); ?>
</label>
</div>

<div class="option"
data-option="option3"
data-correct="<?php echo $row['correct_option']; ?>">

<label>
<input type="radio"
name="answer[<?php echo $row['id']; ?>]"
value="option3"
onclick="checkAnswer(this)">
<?php echo htmlspecialchars($row['option3']); ?>
</label>
</div>

<div class="option"
data-option="option4"
data-correct="<?php echo $row['correct_option']; ?>">

<label>
<input type="radio"
name="answer[<?php echo $row['id']; ?>]"
value="option4"
onclick="checkAnswer(this)">
<?php echo htmlspecialchars($row['option4']); ?>
</label>
</div>

</div>
<?php
$questionNo++;
}
?>
<div class="buttons">

<button
type="button"
id="prevBtn"
onclick="previousQuestion()"
style="display:none;">
← Previous
</button>

<button
type="button"
id="nextBtn"
onclick="nextQuestion()"
disabled>
Next →
</button>

<button
type="submit"
id="submitBtn"
style="display:none;"
disabled>
Submit Quiz
</button>

</div>
</form>
</div>

</main>
<footer>
<p>
&copy; 2026 QuizMaster | Developed by Gita Kumari Pant
</p>
</footer>


<script>
// Get all questions(question-box ek class ho junjun element sanga yo class xa tyo sabai questionBoxes ma store hunxa) 
// simply it means questionboxes = all the questions in the quiz

const questionBoxes = document.querySelectorAll(".question-box");

// total questions store garna ko lagi totalQuestions variable ma questionBoxes ko length store garxa
const totalQuestions = questionBoxes.length;

// Current question index
let currentIndex = 0;
// when user selects an answer, checkAnswer function is called
function checkAnswer(radio){
    // it find nearest question-box element to the selected radio button and store it in questionBox variable
    let questionBox = radio.closest(".question-box");
    // Prevent changing answer again
    if(questionBox.dataset.answered=="yes"){
        return;
    }

    questionBox.dataset.answered="yes";
    // Disable other radio buttons(find all radio buttons in the questionBox and disable them except the selected one)
    let radios = questionBox.querySelectorAll("input[type='radio']");
    //it checks the radio button that was clicked and disables all other radio buttons in the same question box
    radios.forEach(function(item){
        if(item !== radio){
            item.disabled=true;
        }
    });
    //store the selected user answer in selected variable
    let selected = radio.value;

    //store the correct answer in correct variable
    let correct = radio.closest(".option").dataset.correct;

 //find all the options inside the current question box 
    let options =  questionBox.querySelectorAll(".option");
    //check each option one by one
    options.forEach(function(option){
        //get the name of the option (option1, option2, option3, option4)
        let optionName = option.dataset.option;
        //if the option name is equal to the correct answer, add the "correct" class to it
        if(optionName == correct){
            option.classList.add("correct");
        }
        //check if the option name is equal to the selected answer and the selected answer is not correct, add the "wrong" class to it(wrong class ma red color hunxa yasle mathi ko wrong class ko css display garxa)
        if(optionName == selected && selected != correct){
       option.classList.add("wrong");
        }
    });

    // Enable next button
    document.getElementById("nextBtn").disabled=false;
    // Enable submit button on last question
    if(currentIndex == totalQuestions-1){
        document.getElementById("submitBtn").disabled=false;
    }
}
//it shows the question whose index is given
function showQuestion(index){
    questionBoxes.forEach(function(box){
        //it remove active class from every question and add active from the above css
        box.classList.remove("active");
    });

    // add active to the required question
    questionBoxes[index].classList.add("active");
    //update the quesition
    document.getElementById("currentQuestion").innerHTML=index+1;
    if(index==0){
        //if the current question is the first question, hide the previous button
        document.getElementById("prevBtn").style.display="none";
    }
    else{
        //if the current question is not the first question, show the previous button
        document.getElementById("prevBtn").style.display="inline-block";
    }

    if(index == totalQuestions-1){
        //if the current question is the last question, hide the next button and show the submit button
        document.getElementById("nextBtn").style.display="none";
        document.getElementById("submitBtn").style.display="inline-block";
        //if the current question is the last question, check if the user has answered it or not, if answered enable the submit button otherwise disable it
        if(questionBoxes[index].dataset.answered=="yes"){
            document.getElementById("submitBtn").disabled=false;
        }
        else{
            document.getElementById("submitBtn").disabled=true;
        }
    }

    else{
        //if the current question is not the last question, show the next button and hide the submit button
        document.getElementById("nextBtn").style.display="inline-block";
        document.getElementById("submitBtn").style.display="none";
        //if the current question is not the last question, check if the user has answered it or not, if answered enable the next button otherwise disable it
        document.getElementById("nextBtn").disabled=true;
        if(questionBoxes[index].dataset.answered=="yes"){
            document.getElementById("nextBtn").disabled=false;
        }
    }
}
//it shows the next question when the next button is clicked
function nextQuestion(){
    if(currentIndex < totalQuestions-1){
        currentIndex++;
        showQuestion(currentIndex);
    }
}
//it shows the previous question when the previous button is clicked
function previousQuestion(){
    if(currentIndex > 0){
        currentIndex--;
        showQuestion(currentIndex);
    }
}
showQuestion(0);
</script>
</body>

</html>