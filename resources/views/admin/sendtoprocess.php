<?php
include 'config.php';
date_default_timezone_set("Asia/Kolkata");
//echo date_default_timezone_get();
//echo date("M d, Y h:i A");
$now=date("Y-m-d h:i:s");
$id=$_GET['id'];
$product=$_GET['product'];
$uid=$_GET['uid'];
$send=mysqli_query($link, "insert into tbl_onprocess (bilty_id,upload_on) values('$id','$now')");
if(mysqli_affected_rows($link)){
	//SEND SMS 
			$getuserinfo=mysqli_query($link,"select * from tbl_user where id='$uid'");
			if(mysqli_num_rows($getuserinfo)>0){
				$userinfo=mysqli_fetch_array($getuserinfo);
				$name=$userinfo['name'];
				$mobile=$userinfo['mobile'];
			}
			
				$msg="Dear $name, Your produce of $product is going  for shorting & grading, Please open our MKC APP for live video.Thank You.";
		        $data = array("api_id" => "API272124593080", "api_password" => "12345678","sms_type" => "T","encoding" => "T","sender_id" => "MKCGZB","phonenumber" => $mobile,"textmessage" => $msg);
$data_string = json_encode($data);
$ch = curl_init('api.bulksmsplans.com/api/SendSMS'); 
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST"); 
curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string); 
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); 
curl_setopt($ch, CURLOPT_HTTPHEADER, array( 'Content-Type: application/json', 'Content-Length: ' . strlen($data_string)) ); 
$result = curl_exec($ch);
//echo $result ;
curl_close($ch);
				
				$savemsg=mysqli_query($link,"insert into tbl_notifi (user_id,msg) values('$uid','$msg')");
				//echo $url;
				
				header("location:all_bilty.php");
}
?>