<?php

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "noiseus_db";

$conn = mysqli_connect($host, $user, $password, $database);
mysqli_set_charset($conn, "utf8mb4");

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}

?>
