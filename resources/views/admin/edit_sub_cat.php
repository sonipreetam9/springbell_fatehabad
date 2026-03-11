<?php
include 'header_top.php';

$id = $_GET['id'];
$sel = mysqli_query($link, "SELECT * FROM eltra_sub_cat WHERE id='$id'");
$dataq = mysqli_fetch_array($sel);

?>
<div class="content">
	<div class="page-header">
		<ol class="breadcrumb">
			<li><a href="index.php">Dashboard</a></li>
			<li class="active">Edit Sub Category</li>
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
								Edit Sub Category
							</div>
							<div class="panel-body">
								<?php
								if (isset($_POST["updtt"])) {
									$select_cat = mysqli_real_escape_string($link, $_REQUEST['select_cat']);
									$short_about = mysqli_real_escape_string($link, $_REQUEST['short_about']);
									$sub_cat = mysqli_real_escape_string($link, $_REQUEST['sub_cat']);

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
									
									$result = mysqli_query($link, "update eltra_sub_cat set select_cat='$select_cat', sub_cat='$sub_cat',file='$service_file1', short_about='$short_about', long_about1='$long_about1' where id=$id ");
									if (mysqli_affected_rows($link)) {
										?>
										<div class="alert alert-success bg-success text-white" role="alert">Sub Category Updated successfully.</div>
									<?php
									} else {
									?>
										<p class="label label-danger"> Error. </p>
								<?php
									}
								}
								?>

								<form method="post" enctype="multipart/form-data">
									<div class="col-md-4 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Select Category</label>
											<select class="form-control" name="select_cat" required="">
												<option value="">Select Category</option>
												<?php
												$q = mysqli_query($link, "select * from eltra_category ");
												while ($datac = mysqli_fetch_array($q)) {
												?>
													<option value="<?= $datac['id']; ?>"   <?php  if($dataq['select_cat']==$datac['id']) echo "selected" ?>   ><?= $datac['category']; ?></option>
												<?php
												}
												?>
											</select>
										</div>
									</div>

									<div class="col-md-5 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Sub Category Name</label>
											<input type="text" class="form-control" name="sub_cat" value="<?php echo $dataq['sub_cat']; ?>">
										</div>
									</div>
									<div class="col-md-3 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Sub Category Image</label>
											<input type="file" class="form-control" name="service_file1">
											<input type="hidden" name="oldfile" value="<?php echo $dataq['file']; ?>" >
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
									<div class="col-md-12 col-xs-12">
										<input type="submit" class="btn btn-default" name="updtt" value="Update">
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
		function countChar(val) {
			var len = val.value.length;
			if (len >= 200) {
				val.value = val.value.substring(0, 200);
			} else {
				$('#charNum').text(200 - len);
			}
		};
	</script>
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