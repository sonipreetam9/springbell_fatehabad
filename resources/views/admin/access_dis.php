<?php
include 'config.php';
$id=$_GET['id'];
$update=mysqli_query($link,"update tbl_products set status=0 where id=$id");
if($update){
	header("location:all_products.php");
}
else {
	header("location:all_products.php");
}
?>