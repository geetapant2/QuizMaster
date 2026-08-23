<?php

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "mcq_quiz";

// Create Connection
$conn = new mysqli($servername, $username, $password, $database);

// Check Connection
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

// Optional: Set Character Encoding
$conn->set_charset("utf8");

?>