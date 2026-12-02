<?php

// Database connection settings

$servername = 'localhost';
$username = 'joshua';       // MySQL user on this machine
$password = 'test_1234';    // MySQL password on this machine
$dbname = 'kalakayak_db';

// Create connection

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// echo 'Connected successfully';

?>