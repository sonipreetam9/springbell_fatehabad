<?php
$uid=$_REQUEST["id"];
include 'config.php'; 
$linkk="delete from eltra_application where id='$uid'";
//echo $linkk;
$select=mysqli_query($link,$linkk);

if(mysqli_affected_rows($link)>0){
	header('Location: add_application.php');
}
else{
header('Location: add_application.php');
}

?>