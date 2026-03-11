<?php
include 'header_top.php';
$id = $_GET['id'];
$sel = mysqli_query($link, "SELECT * FROM tbl_robotic_solutions WHERE id='$id'");
$dataq = mysqli_fetch_array($sel);
$uuuu = $dataq['cat_id'];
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
			<li class="active">Edit Robotic Solutions</li>
		</ol>
	</div>
	<div class="container-padding container-widget">
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-title">
						Edit Robotic Solutions
					</div>
					<?php
					if (isset($_POST["btnsave"])) {

						$short_about = mysqli_real_escape_string($link, $_REQUEST['short_about']);

						$titleee = $_POST['title'];
						$title = base64_encode($titleee);
						$editordata = $_POST['editordata'];
						$enncc = base64_encode($editordata);


						$filepath = mysqli_real_escape_string($link, $_REQUEST['oldfile']);
						if (empty($_FILES['service_file1']['tmp_name']) || !is_uploaded_file($_FILES['service_file1']['tmp_name'])) {
							$service_file1 = $filepath;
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


						$queryy = "update tbl_robotic_solutions set title='$title', short_about='$short_about', editordata='$enncc', file='$service_file1' where id=$id";
						//echo $queryy;
						$result = mysqli_query($link, $queryy);
						if ($queryy) {
							?>
							<div class="alert alert-success bg-success text-white" role="alert">Updated successfully.</div>
						<?php

						} else {
						?>
							<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>
					<?php
						}
					}
					?>

					<div class="panel-body">
						<form method="post" enctype="multipart/form-data">
						<div class="col-md-3 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Select Robotic Type</label>
									<select class="form-control" name="robotic_type" required="">
										<option value="">Select Robotic Type</option>
										<option value="1"  <?php  if($dataq['robotic_type']=="1")  echo "selected";  ?>  >Manipulators</option>
										<option value="2"  <?php  if($dataq['robotic_type']=="2")  echo "selected";  ?>  >Mobile Robots</option>
									</select>
								</div>
							</div>
							<div class="col-md-6 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Title</label>
									<input type="text" class="form-control" name="title" value="<?php echo base64_decode($dataq['title']); ?>">
								</div>
							</div>
							<div class="col-md-3 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Image</label>
									<input type="file" class="form-control" name="service_file1">
									<input type="hidden" name="oldfile" value="<?php echo $dataq['file']; ?>" />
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
									<label for="input1" class="form-label">Description</label>
									<textarea class="summernote" name="editordata"><?php echo base64_decode($dataq['editordata']); ?></textarea>
								</div>
							</div>

							<div class="col-md-12 col-xs-12">
								<input type="submit" class="btn btn-default" name="btnsave" value="Update">
							</div>

						</form>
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
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.js"></script>
<script>
	$(document).ready(function() {
		$('.summernote').summernote();
	});
</script>
<script>
	$(document).ready(function() {

		$('#example0').DataTable();

	});
</script>
<script>
	$(document).ready(function() {

		$('#example11').DataTable();

	});
</script>
<script>
	function getdata(tid) {

		//alert(tid);
		$.ajax({

			url: "unit.php",
			method: "post",
			data: {
				id: tid
			},
			dataType: "json",
			success: function(data) {
				$("#e1w").html("");
				$("#e1w").append("<option value='0' > No Sub_category </option> ");
				$.each(data, function(i, val) {
					var result = '<option value="' + val.id + '">' + val.sub_cat + '</option>';
					$("#e1w").append(result);
				});

			}
		});
	}
</script>