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
				<li class="active">Add Service</li>
			</ol>
		</div>
	<div class="container-padding container-widget">
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-title">
						Add Service
					</div>
					<div class="panel-body">
						<?php
						if (isset($_REQUEST["btnsave"])) {

							$title = mysqli_real_escape_string($link, $_REQUEST['title']);
							$editordata = $_POST['editordata'];
								$enncc = base64_encode($editordata);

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

							$queryy = "insert into tbl_service (title,text,file) values('$title','$enncc','$filepath2')";
							//echo $queryy;
							$result = mysqli_query($link, $queryy);
							if (mysqli_affected_rows($link)) {

								?>
								<div class="alert alert-success bg-success text-white" role="alert"><strong>Well done!</strong> Services Added successfully.</div>
							<?php

							} else {
							?>
								<div class="alert alert-danger bg-danger text-white mb-0" role="alert"><strong>Oh no!</strong> Not successfully try submitting again.</div>
						<?php
							}
						}
						?>

						<form method="post" enctype="multipart/form-data">
							<div class="col-md-8 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Title</label>
									<input type="text" class="form-control" name="title">
								</div>
							</div>
							
							<div class="col-md-4 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Service image (image size 500X500)</label>
									<input type="file" name="file" required="true" class="form-control" />
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
									<div class="form-group">
										<label for="input1" class="form-label">About Service</label>
										<textarea id="summernote" name="editordata" required=""></textarea>
									</div>
								</div>
							<div class="col-md-12 col-xs-12">
								<input type="submit" class="btn btn-default" name="btnsave" value="Submit">
							</div>
						</form>
					</div>
				</div>
			</div>
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-title">
						All Service
					</div>
					<div class="panel-body table-responsive">
						<table id="example0" class="table display">
							<thead>
								<tr>
									<th>Sr No.</th>
									<th>Title</th>
									<th>Photo</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								<?php

								$result = mysqli_query($link, "select * from tbl_service order by id desc") or die(mysqli_error($link));
								if (mysqli_num_rows($result) > 0) {
									$i = 0;
									while ($row = mysqli_fetch_array($result)) {
										$i++;

								?>
										<tr>
											<td><?php echo $i; ?></td>
											<td><?php echo $row['title']; ?></td>
											<td>
												<?php
												if ($row['file'] == "") {
												?>
													<img src="no_pic.jpg" style="height: 30px; width: 30px;">
												<?php
												} else {
												?>
													<img src="<?php echo $row['file']; ?>" style="height: 30px; width: 30px;">
												<?php
												}
												?>
											</td>
											<td>
												<?php if ($row['status'] == '0') {
													echo "Show";
												} else {
													echo "Hide";
												}

												?>
											</td>
											<td>
												<a href="view_service.php?id=<?= $row['id']; ?>" class="btn btn-info btn-xs eye"><i class="fa fa-eye"></i> View</a>
												<a href="edit_service.php?id=<?= $row['id']; ?>" class="btn btn-info btn-xs edit"><i class="fa fa-edit"></i> Edit</a>
												<a href="delete_service.php?uid=<?= $row['id']; ?>" class="btn btn-info btn-xs trash"><i class="fa fa-trash"></i> Delete</a>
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
<?php
include 'footer.php';
?>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.js"></script>
	<script>
		$(document).ready(function() {
			$('#summernote').summernote();
		});
	</script>
<script src="js/datatables/datatables.min.js"></script>
<script>
	$(document).ready(function() {
		$('#example0').DataTable();
	});
</script>