<?php
include 'header_top.php';
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.css" rel="stylesheet">
<style>
	.note-editor.note-frame.panel.panel-default {
		padding: 0px;
	}
</style>
<div class="content">
	<div class="page-header">
		<ol class="breadcrumb">
			<li><a href="index.php">Dashboard</a></li>
			<li class="active">Add Slider</li>
		</ol>
	</div>
	<div class="container-padding container-widget">
		<div class="row">
			<div class="col-md-6">
				<div class="panel panel-default">
					<div class="panel-title">
						Add Slider
					</div>
					<div class="panel-body">
						<?php
						if (isset($_REQUEST["btnsave"])) {

							if (empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
								$filepath2 = null;
							} else {
								$filename1 = $_FILES['file']['name'];
								$targetfile = "uploads/";
								$filetmp1 = $_FILES['file']['tmp_name'];
								$imageFileType1 = pathinfo($filename1);


								$ran = rand(999, 999999);
								if ($imageFileType1["extension"] != "jpg" && $imageFileType1["extension"] != "png" && $imageFileType1["extension"] != "jpeg" && $imageFileType1["extension"] != "gif" && $imageFileType1["extension"] != "JPG") {

						?>
									<div class="alert alert-danger bg-danger text-white mb-0" role="alert"><strong>Oh no!</strong> Only jpg,png,jpeg and gif's are allowed.Not successfully try submitting again.</div>
								<?php
								} else {
									@move_uploaded_file($filetmp1, "uploads/" . $ran . date("Y-m-d") . '.' . $imageFileType1["extension"]);
									$filepath2 = "uploads/" . $ran . date("Y-m-d") . '.' . $imageFileType1["extension"];
								}
							}

							$queryy = "insert into tbl_slider (file) values('$filepath2')";
							//echo $queryy;
							$result = mysqli_query($link, $queryy);
							if (mysqli_affected_rows($link)) {

								?>
								<div class="alert alert-success bg-success text-white" role="alert"><strong>Well done!</strong> Slider added successfully.</div>
							<?php
							} else {
							?>
								<div class="alert alert-danger bg-danger text-white mb-0" role="alert"><strong>Oh no!</strong> Not successfully try submitting again.</div>
						<?php
							}
						}
						?>

						<form method="post" enctype="multipart/form-data">
							<div class="col-md-12 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Add slider Images(width: 1920px Height: 530px)</label>
									<input type="file" class="form-control" name="file" required>
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
								<input type="submit" class="btn btn-default" name="btnsave" value="Submit">
							</div>
						</form>
					</div>
				</div>
			</div>





			<div class="col-md-6">
				<div class="panel panel-default">
					<div class="panel-title">
						All Slider
					</div>
					<div class="panel-body">
						<?php
						if (isset($_POST["Apply"])) {
							$bill = $_POST['id'];
							$result = mysqli_query($link, "DELETE FROM tbl_slider where id=$bill ");
							if ($result) {
						?>
								<div class="alert alert-success bg-success text-white" role="alert">Delete successfully.</div>
							<?php
							} else {
							?>
								<p class="label label-danger"> Error. </p>
						<?php
							}
						}
						?>
						<div class="table-responsive">
							<table id="example0" class="table display">
								<thead>
									<tr>
										<th>Sr No.</th>
										<th>Photo</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$result = mysqli_query($link, "select * from tbl_slider order by id desc");
									if (mysqli_num_rows($result) > 0) {
										$i = 0;
										while ($row = mysqli_fetch_array($result)) {
											$i++;
									?>
											<tr>
												<td><?php echo $i; ?></td>
												<td>
													<?php
													if ($row['file'] == "") {
													?>
														<img src="no_pic.jpg" style="height: 40px;">
													<?php
													} else {
													?>
														<img src="<?php echo $row['file']; ?>" style="height: 40px;">
													<?php
													}
													?>
												</td>
												<td>
													<form method="post" enctype="multipart/form-data">
														<input type="hidden" value="<?php echo $row['id']; ?>" name="id">
														<input type="submit" class="btn btn-success" name="Apply" value="Delete">
													</form>
												</td>
											</tr>
									<?php
										}
									} else {
									}
									?>
								</tbody>
							</table>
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