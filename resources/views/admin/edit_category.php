<?php
include 'header_top.php';

$id = $_GET['id'];
$sel = mysqli_query($link, "SELECT * FROM eltra_category WHERE id='$id'");
$dataq = mysqli_fetch_array($sel);

?>
<div class="content">
	<div class="page-header">
		<ol class="breadcrumb">
			<li><a href="index.php">Dashboard</a></li>
			<li class="active">Update Category</li>
		</ol>
	</div>
	<div class="container-padding container-widget">
		<div class="row">
			<!-- Start Panel -->
			<div class="col-md-12">
				<div class="row">
					<div class="col-md-12">
						<div class="panel panel-default">
							<div class="panel-title">
								Update Category
							</div>
							<div class="panel-body">
								<?php
								if (isset($_POST["updt"])) {
									$category = mysqli_real_escape_string($link, $_REQUEST['category']);
									$short_about = mysqli_real_escape_string($link, $_REQUEST['short_about']);
									$titleee = $_POST['long_about1'];
									$long_about1 = base64_encode($titleee);

									$filepath = mysqli_real_escape_string($link, $_REQUEST['oldfile']);
													
									if(empty($_FILES['service_file1']['tmp_name']) || !is_uploaded_file($_FILES['service_file1']['tmp_name']))
									{
									$service_file1=$filepath;
									}
									else
									{
									$imagno = $_FILES['service_file1']['name'];
									$ran=rand(9999999, 99999999999);
									$imagename=$ran.$imagno;
									$source = $_FILES['service_file1']['tmp_name'];
									$target = "uploads/".$imagename;
									move_uploaded_file($source, $target);
							
									$service_file1 = $imagename;
									$save = "uploads/" . $service_file1; //This is the new file you saving
									$file = "uploads/" . $service_file1; //This is the original file
									$service_file1 = "uploads/".$service_file1;
									list($width, $height) = getimagesize($file); 
							
									$tn = imagecreatetruecolor($width, $height);
							
									//$image = imagecreatefromjpeg($file);
									$info = getimagesize($target);
									if ($info['mime'] == 'image/jpeg'){
										$image = imagecreatefromjpeg($file);
									}elseif ($info['mime'] == 'image/gif'){
										$image = imagecreatefromgif($file);
									}elseif ($info['mime'] == 'image/png'){
										$image = imagecreatefrompng($file);
									}
							
									imagecopyresampled($tn, $image, 0, 0, 0, 0, $width, $height, $width, $height);
									imagejpeg($tn, $save, 40);
								}






								$filepath2 = mysqli_real_escape_string($link, $_REQUEST['oldfile2']);
													
								if(empty($_FILES['service_file2']['tmp_name']) || !is_uploaded_file($_FILES['service_file2']['tmp_name']))
								{
								$service_file2=$filepath2;
								}
								else
								{
								$imagno = $_FILES['service_file2']['name'];
								$ran=rand(9999999, 99999999999);
								$imagename=$ran.$imagno;
								$source = $_FILES['service_file2']['tmp_name'];
								$target = "uploads/".$imagename;
								move_uploaded_file($source, $target);
						
								$service_file2 = $imagename;
								$save = "uploads/" . $service_file2; //This is the new file you saving
								$file = "uploads/" . $service_file2; //This is the original file
								$service_file2 = "uploads/".$service_file2;
								list($width, $height) = getimagesize($file); 
						
								$tn = imagecreatetruecolor($width, $height);
						
								//$image = imagecreatefromjpeg($file);
								$info = getimagesize($target);
								if ($info['mime'] == 'image/jpeg'){
									$image = imagecreatefromjpeg($file);
								}elseif ($info['mime'] == 'image/gif'){
									$image = imagecreatefromgif($file);
								}elseif ($info['mime'] == 'image/png'){
									$image = imagecreatefrompng($file);
								}
						
								imagecopyresampled($tn, $image, 0, 0, 0, 0, $width, $height, $width, $height);
								imagejpeg($tn, $save, 40);
							}

							



									$adasdf = "update eltra_category set category='$category', file='$service_file1', banner='$service_file2', short_about='$short_about', long_about1='$long_about1' where id=$id ";
									//echo $adasdf;
									$result = mysqli_query($link, $adasdf);
									if ($result) {
										?>
										<div class="alert alert-success bg-success text-white" role="alert">Category Updated successfully.</div>
									<?php
									} else {
									?>
										<p class="label label-danger"> Error. </p>
								<?php
									}
								}
								?>

								<form method="post" enctype="multipart/form-data">
									<div class="col-md-8 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Category Name</label>
											<input type="text" class="form-control" name="category" value="<?php echo $dataq['category']; ?>">
										</div>
									</div>
									<div class="col-md-2 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Thumb Image</label>
											<input type="file" class="form-control" name="service_file1">
											<input type="hidden" name="oldfile" value="<?php echo $dataq['file']; ?>" />
											<?php
											if ($dataq['file'] == "") {
											?>
												<img src="no_pic.jpg" style="height: 30px; width: 30px;">
											<?php
											} else {
											?>
												<img src="<?php echo $dataq['file']; ?>" style="height: 50px; margin-top: 20px;">
											<?php
											}
											?>
										</div>
									</div>
									<div class="col-md-2 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Banner Image</label>
											<input type="file" class="form-control" name="service_file2">
											<input type="hidden" name="oldfile2" value="<?php echo $dataq['banner']; ?>" />
											<?php
											if ($dataq['banner'] == "") {
											?>
												<img src="no_pic.jpg" style="height: 30px; width: 30px;">
											<?php
											} else {
											?>
												<img src="<?php echo $dataq['banner']; ?>" style="height: 50px; margin-top: 20px;">
											<?php
											}
											?>
										</div>
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Short Description</label>
											<input type="text" class="form-control" name="short_about" value="<?php echo $dataq['short_about']; ?>">
										</div>
									</div>
									<div class="col-md-12 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Long Description</label>
											<textarea name="long_about1" rows="5" class="form-control"><?= base64_decode($dataq['long_about1']); ?></textarea>
										</div>
									</div>
									<div class="col-md-6 col-xs-12">
										<input type="submit" name="updt" class="btn btn-success" value="Update">
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
include 'footer.php';
?>
<script src="js/datatables/datatables.min.js"></script>
<script>
	$(document).ready(function() {
		$('#example0').DataTable();
	});
</script>