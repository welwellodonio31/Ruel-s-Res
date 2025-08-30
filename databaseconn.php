<?php
$servername = "localhost";   // usually "localhost"
$username   = "root";        // your MySQL username (default is "root")
$password   = "";            // your MySQL password (default is empty in XAMPP)
$dbname     = "dbact2"; // replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
