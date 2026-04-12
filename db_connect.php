<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default password in XAMPP is empty
$dbname = "user"; // Change to your actual DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>