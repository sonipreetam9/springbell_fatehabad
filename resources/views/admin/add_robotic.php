<?php
include 'header_top.php';
?>
<style>
	.note-editor.note-frame.panel.panel-default {
		padding: 0px;
	}
</style>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.css" rel="stylesheet">
<div class="content">
	<div class="page-header">
		<ol class="breadcrumb">
			<li><a href="index.php">Dashboard</a></li>
			<li class="active">Add Robotic Solutions</li>
		</ol>
	</div>
	<div class="container-widget">
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-title">
						Add Robotic Solutions
					</div>
					<div class="panel-body">
						<?php
						if (isset($_POST["btnsave"])) {

							$robotic_type = mysqli_real_escape_string($link, $_REQUEST['robotic_type']);
							$short_about = mysqli_real_escape_string($link, $_REQUEST['short_about']);
							$titleee = $_POST['title'];
							$title = base64_encode($titleee);
							$editordata = $_POST['editordata'];
							$enncc = base64_encode($editordata);

							if (empty($_FILES['service_file1']['tmp_name']) || !is_uploaded_file($_FILES['service_file1']['tmp_name'])) {
								$service_file1 = null;
							} else {
								$imagno = $_FILES['service_file1']['name'];
								$ran = rand(9999999, 99999999999);
								$imagename = $ran . $imagno;
								$source = $_FILES['service_file1']['tmp_name'];
								$target = "uploads/" . $imagename;
								move_uploaded_file($source, $target);

								$service_file1 = $imagename;
								$save = "uploads/" . $service_file1; //This is the new file you saving
								$file = "uploads/" . $service_file1; //This is the original file
								$service_file1 = "uploads/" . $service_file1;
								list($width, $height) = getimagesize($file);

								$tn = imagecreatetruecolor($width, $height);

								//$image = imagecreatefromjpeg($file);
								$info = getimagesize($target);
								if ($info['mime'] == 'image/jpeg') {
									$image = imagecreatefromjpeg($file);
								} elseif ($info['mime'] == 'image/gif') {
									$image = imagecreatefromgif($file);
								} elseif ($info['mime'] == 'image/png') {
									$image = imagecreatefrompng($file);
								}

								imagecopyresampled($tn, $image, 0, 0, 0, 0, $width, $height, $width, $height);
								imagejpeg($tn, $save, 40);
							}


							$queryy = "insert into tbl_robotic_solutions (robotic_type,title,short_about,editordata,file) values('$robotic_type','$title','$short_about','$enncc','$service_file1')";
							//echo $queryy;
							$result = mysqli_query($link, $queryy);
							if (mysqli_affected_rows($link)) {
						?>
								<div class="alert alert-success bg-success text-white" role="alert">Added successfully.</div>
							<?php

							} else {
							?>
								<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>
						<?php
							}
						}
						?>

						<form method="post" enctype="multipart/form-data">
							<div class="col-md-3 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Select Robotic Type</label>
									<select class="form-control" name="robotic_type" required="">
										<option value="">Select Robotic Type</option>
										<option value="1">Manipulators</option>
										<option value="2">Mobile Robots</option>
									</select>
								</div>
							</div>
							<div class="col-md-6 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Robotic Solutions Title</label>
									<input type="text" class="form-control" name="title" required="">
								</div>
							</div>
							<div class="col-md-3 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Robotic Solutions Image</label>
									<input type="file" class="form-control" name="service_file1" accept="image/png, image/jpeg" required="">
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Short Description</label>
									<input type="text" class="form-control" name="short_about" required="">
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Robotic Solutions Details</label>
									<textarea class="summernote" name="editordata" required=""></textarea>
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
								<input type="submit" class="btn btn-default " name="btnsave" value="Submit">
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php
include 'footer.php';
?>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.js"></script>
<script>
	$(document).ready(function() {
		$('.summernote').summernote();
	});
</script>