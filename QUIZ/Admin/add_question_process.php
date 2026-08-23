<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Database Connection
include("../Configuration/db.php");

// Check if form is submitted
if(isset($_POST['add_question'])){

    // Get form data
    $question = trim($_POST['question']);
    $option1 = trim($_POST['option1']);
    $option2 = trim($_POST['option2']);
    $option3 = trim($_POST['option3']);
    $option4 = trim($_POST['option4']);
    $correct_option = $_POST['correct_option'];

    // Insert question
    $sql = "INSERT INTO questions
            (question, option1, option2, option3, option4, correct_option)
            VALUES
            ('$question', '$option1', '$option2', '$option3', '$option4', '$correct_option')";

    if(mysqli_query($conn, $sql)){

        echo "<script>
                alert('Question Added Successfully!');
                window.location='add_question.php';
              </script>";

    }else{

        echo "<script>
                alert('Failed to Add Question!');
                window.history.back();
              </script>";

    }

}else{

    header("Location: add_question.php");
    exit();

}

mysqli_close($conn);
?>