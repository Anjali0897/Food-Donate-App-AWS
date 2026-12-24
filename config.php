<?php

$servername = getenv('mysql -h mysqldb.cp0a8wmwo2zm.us-east-2.rds.amazonaws.com -u admin -p');
$username   = getenv('admin');
$password   = getenv('admin123');
$dbname     = getenv('foodbank');

$conn = mysqli_connect(
    $servername,
    $username,
    $password,
    $dbname
);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
