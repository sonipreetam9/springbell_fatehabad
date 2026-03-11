<?php
include 'config.php';
$id=$_GET['id'];
$update=mysqli_query($link,"update tbl_user set status=0 where id=$id");
if($update){
	header("location:all_user.php");
}
else {
	header("location:all_user.php");
}
?>