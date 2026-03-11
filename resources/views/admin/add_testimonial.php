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
			<li class="active">Add Testimonial</li>
		</ol>
	</div>
	<div class="container-padding container-widget">
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-title">
						Add Testimonial
					</div>
					<div class="panel-body">
						<?php
						if (isset($_REQUEST["btnsave"])) {
							$personname = mysqli_real_escape_string($link, $_REQUEST['personname']);
							$personposition = mysqli_real_escape_string($link, $_REQUEST['personposition']);
							$msg = mysqli_real_escape_string($link, $_REQUEST['msg']);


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

							$queryy = "insert into tbl_testi (personname,personposition,msg,file) 
						values('$personname','$personposition','$msg','$filepath2')";
							//echo $queryy;
							$result = mysqli_query($link, $queryy);
							if (mysqli_affected_rows($link)) {

								?>
								<div class="alert alert-success bg-success text-white" role="alert"><strong>Well done!</strong> Testimonial added successfully.</div>
							<?php
							} else {
							?>
								<div class="alert alert-danger bg-danger text-white mb-0" role="alert"><strong>Oh no!</strong> Not successfully try submitting again.</div>
						<?php
							}
						}
						?>

						<form method="post" enctype="multipart/form-data">
							<div class="col-md-4 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Name</label>
									<input type="text" class="form-control" name="personname">
								</div>
							</div>
							<div class="col-md-4 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Position</label>
									<input type="text" class="form-control" name="personposition">
								</div>
							</div>
							<div class="col-md-4 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Photo (width: 200px Height: 200px)</label>
									<input type="file" class="form-control" name="file" required>
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Massage</label>
									<input type="text" class="form-control" name="msg" required>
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
						All Testimonials
					</div>
					<div class="panel-body">
						<?php
						if (isset($_POST["updatess"])) {
							$personname = mysqli_real_escape_string($link, $_REQUEST['personname']);
							$personposition = mysqli_real_escape_string($link, $_REQUEST['personposition']);
							$msg = mysqli_real_escape_string($link, $_REQUEST['msg']);

							$bill = $_POST['id'];

							$filepath = mysqli_real_escape_string($link, $_REQUEST['oldfile']);
							if (empty($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
								$filepath2 = $filepath;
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

							$result = mysqli_query($link, "update tbl_testi set personname='$personname', personposition='$personposition', msg='$msg', file='$filepath2' where id=$bill ");
							if ($result) {
								header('Location: ' . $_SERVER['PHP_SELF']);
								?>
								<div class="alert alert-success bg-success text-white" role="alert">Update Details</div>
							<?php
							} else {
							?>
								<p class="label label-danger"> Error. </p>
						<?php
							}
						}
						?>
						<?php
						if (isset($_POST["Apply"])) {
							$bill = $_POST['id'];
							$result = mysqli_query($link, "DELETE FROM tbl_testi where id=$bill ");
							if ($result) {
								header('Location: ' . $_SERVER['PHP_SELF']);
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
										<th>Person Name</th>
										<th>Person Position</th>
										<th>Photo</th>
										<th>Msg</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$result = mysqli_query($link, "select * from tbl_testi order by id desc");
									if (mysqli_num_rows($result) > 0) {
										$i = 0;
										while ($row = mysqli_fetch_array($result)) {
											$i++;
									?>
											<tr>
												<td><?php echo $i; ?></td>
												<td><?php echo $row['personname']; ?></td>
												<td><?php echo $row['personposition']; ?></td>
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
												<td><?php echo $row['msg']; ?></td>
												<td>
													<a data-toggle="modal" data-target="#update<?= $row['id']; ?>" class="btn btn-icon btn-xs btn-success mr-1">
														Update Details
													</a>

													<div class="modal fade modalbox" id="update<?= $row['id']; ?>" tabindex="-1" role="dialog" style="display: none;">
														<div class="modal-dialog modal-lg">
															<div class="modal-content">
																<div class="modal-header">
																	<button type="button" class="close" data-dismiss="modal">&times;</button>
																	<h4 class="modal-title">Update</h4>
																</div>
																<div class="modal-body">
																	<form method="post" enctype="multipart/form-data">
																		<input type="hidden" value="<?php echo $row['id']; ?>" name="id">
																		<div class="row">
																			<div class="col-md-4 col-xs-12">
																				<div class="form-group">
																					<label for="input1" class="form-label">Name</label>
																					<input type="text" class="form-control" name="personname" value="<?= $row['personname']; ?>">
																				</div>
																			</div>
																			<div class="col-md-4 col-xs-12">
																				<div class="form-group">
																					<label for="input1" class="form-label">Position</label>
																					<input type="text" class="form-control" name="personposition" value="<?= $row['personposition']; ?>">
																				</div>
																			</div>
																			<div class="col-md-4 col-xs-12">
																				<div class="form-group">
																					<label for="input1" class="form-label">Profile image</label>
																					<input type="file" class="form-control" name="file">
																					<input type="hidden" name="oldfile" value="<?= $row['file']; ?>" />
																				</div>
																			</div>
																			<div class="col-md-12 col-xs-12">
																				<div class="form-group">
																					<label for="input1" class="form-label">MSG</label>
																					<input type="text" class="form-control" name="msg" value="<?= $row['msg']; ?>">
																				</div>
																			</div>
																			<div class="col-md-12 col-xs-12">
																				<input type="submit" class="btn btn-success" name="updatess" value="Update Details">
																				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
																			</div>
																		</div>
																	</form>
																</div>
															</div>
														</div>
													</div>

													<form method="post" enctype="multipart/form-data">
														<input type="hidden" value="<?php echo $row['id']; ?>" name="id">
														<input type="submit" class="btn btn-success btn-xs" name="Apply" value="Delete">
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