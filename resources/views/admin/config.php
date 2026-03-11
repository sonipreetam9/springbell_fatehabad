<?php
$link = mysqli_connect("localhost", "root", "", "smart_education");
mysqli_set_charset($link, 'utf8');
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
?>