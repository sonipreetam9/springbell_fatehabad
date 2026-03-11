<?php
$uid=$_REQUEST["uid"];
include 'config.php'; 
$linkk="delete from eltra_sub_cat where id='$uid'";
//echo $linkk;
$select=mysqli_query($link,$linkk);
if(mysqli_affected_rows($link)>0){
	header('Location: sub_cat.php');
}
else{
header('Location: sub_cat.php');
}
?>