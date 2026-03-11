<?php
include 'header_top.php';
$id = $_GET['id'];
$sel = mysqli_query($link, "SELECT * FROM eltra_products WHERE id='$id'");
$dataq = mysqli_fetch_array($sel);
$uuuu = $dataq['cat_id'];
$ss = $dataq['sub_cat_id'];

$au = mysqli_query($link, "select * from eltra_category WHERE id='$uuuu'");
$o = mysqli_fetch_array($au);
$afff = "select * from eltra_sub_cat WHERE id='$ss'";
$auxdf = mysqli_query($link, $afff);
$ccc = mysqli_fetch_array($auxdf);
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
			<li class="active">Edit Product</li>
		</ol>
	</div>
	<div class="container-padding container-widget">
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-title">
						Edit Product
					</div>
					<?php
					if (isset($_POST["btnsave"])) {

						$category = mysqli_real_escape_string($link, $_REQUEST['category']);
						$sub_cat = mysqli_real_escape_string($link, $_REQUEST['sub_cat']);
						$product_code = mysqli_real_escape_string($link, $_REQUEST['product_code']);

						$product_type = mysqli_real_escape_string($link, $_REQUEST['product_type']);

						$titleee = $_POST['title'];
						$title = base64_encode($titleee);
						$editordata = $_POST['editordata'];
						$enncc = base64_encode($editordata);
						$technical = $_POST['technical'];
						$technical2 = base64_encode($technical);

						$filepathadr = mysqli_real_escape_string($link, $_POST['adr_oldfile']);
						if (empty($_FILES['adr_cover']['tmp_name']) || !is_uploaded_file($_FILES['adr_cover']['tmp_name'])) {
							$filepath2adr = $filepathadr;
						} else {
							$filename1adr = $_FILES['adr_cover']['name'];
							$targetfile = "uploads/";
							$filetmp1 = $_FILES['adr_cover']['tmp_name'];
							$imageFileType1 = pathinfo($filename1adr);

							$ran = rand(999, 999999);
							if ($imageFileType1["extension"] != "jpg" && $imageFileType1["extension"] != "png" && $imageFileType1["extension"] != "jpeg" && $imageFileType1["extension"] != "gif" && $imageFileType1["extension"] != "JPG") {
							?>
								<p class="label label-success"> Only pdf are allowed. </p>
							<?php
							} else {
								@move_uploaded_file($filetmp1, "uploads/" . $ran . date("Y-m-d") . '.' . $imageFileType1["extension"]);
								$filepath2adr = "uploads/" . $ran . date("Y-m-d") . '.' . $imageFileType1["extension"];
							}
						}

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


						$queryy = "update eltra_products set cat_id='$category',sub_cat_id='$sub_cat',title='$title',product_code='$product_code', product_type='$product_type', editordata='$enncc',technical='$technical2',download='$filepathadr', file='$service_file1' where id=$id";
						//echo $queryy;
						$result = mysqli_query($link, $queryy);
						if ($queryy) {
							?>
							<div class="alert alert-success bg-success text-white" role="alert">Product Updated successfully.</div>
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
									<label for="input1" class="form-label">Select Category</label>
									<select class="form-control js-example-basic-single" name="category" onchange="getdata(this.value)">
										<?php
										$q2 = mysqli_query($link, "select * from eltra_category");
										while ($data2 = mysqli_fetch_array($q2)) {
										?>
											<option value="<?= $data2['id']; ?>" <?php if ($data2['id'] == $dataq['cat_id']) echo "selected"; ?>><?= $data2['category']; ?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-md-3 col-xs-12">
								<div class="form-group id_100">
									<label for="input1" class="form-label">Existed Sub Category</label>

									<input type="text" readonly="" class="form-control" value=" <?php echo $ccc['sub_cat']; ?> ">
									<input type="hidden" name="sub_cat" value=" <?php echo $dataq['sub_cat_id']; ?>" >
								</div>
							</div>
							<div class="col-md-3 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Select Sub Category</label>
									<select id="e1w" name="sub_cat" class="form-control">

									</select>
								</div>
							</div>
							<div class="col-md-3 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Select Product Types</label>
									<select class="form-control" name="product_type">
										<option value="0">Select Product Type</option>
										<?php
										$qq = mysqli_query($link, "select * from products_type where status='0'");
										while ($datac = mysqli_fetch_array($qq)) {
										?>
											<option value="<?= $datac['id']; ?>"  <?php if ($datac['id'] == $dataq['product_type']) echo "selected"; ?>  ><?= $datac['title']; ?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							<div class="col-md-6 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Title</label>
									<input type="text" class="form-control" maxlength="200" name="title" onkeyup="countChar(this)" value="<?php echo base64_decode($dataq['title']); ?>">
									<div id="charNum">You can only add 200 character</div>
								</div>
							</div>
							<div class="col-md-2 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Product Code</label>
									<input type="text" class="form-control" name="product_code" value="<?php echo $dataq['product_code']; ?>">
								</div>
							</div>
							<div class="col-md-2 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Product Image</label>
									<input type="file" class="form-control" name="service_file1">
									<input type="hidden" name="oldfile" value="<?php echo $dataq['file']; ?>" />
								</div>
							</div>
							<div class="col-md-2 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Installation Manual PDF</label>
									<input type="file" class="form-control" name="adr_cover">
									<input type="hidden" name="adr_oldfile" value="<?php echo $dataq['download']; ?>" />
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Short Description</label>
									<textarea class="summernote" name="editordata"><?php echo base64_decode($dataq['editordata']); ?></textarea>
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Long Description & features</label>
									<textarea class="summernote" name="technical"><?php echo base64_decode($dataq['technical']); ?></textarea>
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