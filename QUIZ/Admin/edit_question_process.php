<?php
session_start();

include("../Configuration/db.php");

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check form submission
if (isset($_POST['update'])) {

    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $question = mysqli_real_escape_string($conn, trim($_POST['question']));
    $option1 = mysqli_real_escape_string($conn, trim($_POST['option1']));
    $option2 = mysqli_real_escape_string($conn, trim($_POST['option2']));
    $option3 = mysqli_real_escape_string($conn, trim($_POST['option3']));
    $option4 = mysqli_real_escape_string($conn, trim($_POST['option4']));
    $correct_option = mysqli_real_escape_string($conn, $_POST['correct_option']);

    // Validate correct option
    $valid_options = array("option1", "option2", "option3", "option4");

    if (!in_array($correct_option, $valid_options)) {

        echo "<script>
                alert('Invalid correct option selected.');
                window.history.back();
              </script>";
        exit();
    }

    // Update question
    $sql = "UPDATE questions SET
                question='$question',
                option1='$option1',
                option2='$option2',
                option3='$option3',
                option4='$option4',
                correct_option='$correct_option'
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {

        echo "<script>
                alert('Question updated successfully!');
                window.location='view_question.php';
              </script>";

    } else {

        echo "<script>
                alert('Failed to update question!');
                window.history.back();
              </script>";
    }

} else {

    header("Location: view_question.php");
    exit();
}

mysqli_close($conn);
?>