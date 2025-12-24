<?php
$servername = "localhost"; 
$username = "root";      
$password = "";          
$dbname = "inventory_db";      

// Create new connection By Using MySQLi extension
$conn = new mysqli($servername, $username, $password, $dbname);

// Checking connection
if ($conn->connect_error) {
    // if there will be any problem
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");

?>