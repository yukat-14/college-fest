<?php
$conn = new mysqli("localhost","root","","college_fest");

if($conn->connect_error){
    die("Database Connection Failed: " . $conn->connect_error);
}
?>