<?php
session_start();

include("../Configuration/db.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Check if question id is provided
if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

    // Check whether question exists
    $check = "SELECT * FROM questions WHERE id='$id'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {

        // Delete question
        $delete = "DELETE FROM questions WHERE id='$id'";

        if (mysqli_query($conn, $delete)) {

            echo "<script>
                    alert('Question deleted successfully.');
                    window.location='view_question.php';
                  </script>";

        } else {

            echo "<script>
                    alert('Failed to delete question.');
                    window.location='view_question.php';
                  </script>";
        }

    } else {

        echo "<script>
                alert('Question not found.');
                window.location='view_question.php';
              </script>";
    }

} else {

    header("Location: view_question.php");
    exit();
}

mysqli_close($conn);
?>