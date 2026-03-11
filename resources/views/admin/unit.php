<?php
require_once 'config.php';
$idd=$_POST['id'];
header('Content-Type: application/json');
$data=array();
$return_array=array();

$sel=mysqli_query($link,"select * from eltra_sub_cat where select_cat='$idd'");
while($d=mysqli_fetch_array($sel)){
    $data['id']=$d['id'];
    $data['sub_cat']=$d['sub_cat'];
    array_push($return_array,$data);
}
echo json_encode($return_array);

?>