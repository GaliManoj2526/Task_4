<?php
// db_connect.php

$servername = "127.0.0.1";
$username = "root"; // CHANGE THIS
$password = "";     // CHANGE THIS
$dbname = "rentflat_blog"; // Use your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();

// Function to check if user is logged in
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("location: login.php");
        exit;
    }
}
?>