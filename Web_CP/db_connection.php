<?php
$servername = "localhost"; // Correct: only localhost
$username = "root";         
$password = "";              // Your password is empty
$database = "bytewars";     
$port = 3306;                // Correct port

// Correct connection with port
$conn = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}