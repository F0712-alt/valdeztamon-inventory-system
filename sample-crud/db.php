<?php
// Database configuration
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'sample_crud_db';

// Create connection
$conn = mysqli_connect($host, $user, $password, $dbname);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>