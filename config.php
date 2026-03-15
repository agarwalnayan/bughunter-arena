<?php

$conn = new mysqli("localhost","root","","bughunter");

if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}

?>