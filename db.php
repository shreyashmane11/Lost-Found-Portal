<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "lost_found";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Database Connection Failed");
}

?>