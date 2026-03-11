<?php
$uid=$_REQUEST["id"];
include 'config.php'; 
$linkk="delete from tbl_robotic_solutions where id='$uid'";
//echo $linkk;
$select=mysqli_query($link,$linkk);

if(mysqli_affected_rows($link)>0){
	header('Location: all_robotic.php');
}
else{
header('Location: all_robotic.php');
}

?>