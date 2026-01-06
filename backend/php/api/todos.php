<?php
$servername = "db";
$username = "root";
$password = "rootpassword";
$dbname = "todo_app";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

$result = $conn->query("Select * from todos");

?>