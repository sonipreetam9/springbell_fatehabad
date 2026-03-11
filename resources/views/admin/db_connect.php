<?php
// db_connect.php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "property";

// Create connection
$link = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($link->connect_error) {
    die("Connection failed: " . $link->connect_error);
}
?>
