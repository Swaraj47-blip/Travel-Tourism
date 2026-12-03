<?php

$server = "localhost";
$username = "root";
$password = "";
$database = "temp_db";

// Create connection

$conn = mysqli_connect(
    $server,
    $username,
    $password,
    $database
);

// Check connection

if (!$conn) {

    die("Database Connection Failed: " . mysqli_connect_error());

}

// Optional

mysqli_set_charset($conn, "utf8");

?>