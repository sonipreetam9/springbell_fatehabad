<?php
$uid=$_REQUEST["id"];
include 'config.php'; 
$linkk="delete from eltra_category where id='$uid'";
//echo $linkk;
$select=mysqli_query($link,$linkk);

if(mysqli_affected_rows($link)>0){
	header('Location: category.php');
}
else{
header('Location: category.php');
}

?>