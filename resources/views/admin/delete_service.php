<?php
$uid=$_REQUEST["uid"];
include 'config.php'; 
$linkk="delete from tbl_service where id='$uid'";
//echo $linkk;
$select=mysqli_query($link,$linkk);

if(mysqli_affected_rows($link)>0){
	header('Location: all_services.php');
}
else{
header('Location: all_services.php');
}
?>