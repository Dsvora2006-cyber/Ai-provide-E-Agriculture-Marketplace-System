<?php
// db_connect.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "e_agriculture_db";

// Define BASE_URL if not already defined
if (!defined('BASE_URL')) {
    define('BASE_URL', '/E-Agriculture/');
}

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

