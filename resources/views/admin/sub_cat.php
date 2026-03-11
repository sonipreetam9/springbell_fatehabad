<?php
include 'header_top.php';
?>
<div class="content">
	<div class="page-header">
		<ol class="breadcrumb">
			<li><a href="index.php">Dashboard</a></li>
			<li class="active">Sub Category</li>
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
								Add Sub Category
							</div>
							<div class="panel-body">
								<?php
								if (isset($_POST["btnsave2"])) {
									$select_cat = mysqli_real_escape_string($link, $_REQUEST['select_cat']);
									$short_about = mysqli_real_escape_string($link, $_REQUEST['short_about']);
									$sub_cat = mysqli_real_escape_string($link, $_REQUEST['sub_cat']);

									$titleee = $_POST['long_about1'];
									$long_about1 = base64_encode($titleee);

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

									$queryy = "insert into eltra_sub_cat (select_cat,sub_cat,file,short_about,long_about1) values('$select_cat','$sub_cat','$service_file1','$short_about','$long_about1')";
									//echo $queryy;
									$result = mysqli_query($link, $queryy);
									if (mysqli_affected_rows($link)) {
								?>
										<div class="alert alert-success bg-success text-white" role="alert">Sub Category added successfully.</div>
									<?php

									} else {
									?>
										<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>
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
													<option value="<?= $datac['id']; ?>"><?= $datac['category']; ?></option>
												<?php
												}
												?>
											</select>
										</div>
									</div>
									<div class="col-md-5 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Sub Category Name</label>
											<input type="text" class="form-control" name="sub_cat" required="">
										</div>
									</div>
									<div class="col-md-3 col-xs-12">
										<div class="form-group">
											<label for="input1" class="form-label">Sub Category Image</label>
											<input type="file" class="form-control" name="service_file1">
											<input type="hidden" name="oldfile" value="<?php echo $row['file']; ?>" />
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
											<label for="input1" class="form-label">Long Description</label>
											<textarea name="long_about1" rows="5" class="form-control"></textarea>
										</div>
									</div>
									<div class="col-md-12 col-xs-12">
										<input type="submit" class="btn btn-default" name="btnsave2" value="SAVE">
									</div>
								</form>
							</div>
						</div>
					</div>
					<div class="col-md-12">
						<div class="panel panel-default">
							<div class="panel-title">
								All Sub Category
							</div>
							<div class="panel-body table-responsive">
								<?php
								if (isset($_POST["Apply"])) {
									$bill = $_POST['id'];
									$result = mysqli_query($link, "DELETE FROM eltra_sub_cat where id=$bill ");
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
								<table id="example0" class="table display">
									<thead>
										<tr>
											<th>Sr No.</th>
											<th>Category Name</th>
											<th>Sub Category Name</th>
											<th>Photo</th>
											<th>Action</th>
										</tr>
									</thead>
									<tbody>
										<?php

										$resultt = mysqli_query($link, "select * from eltra_sub_cat order by id desc");
										if (mysqli_num_rows($resultt) > 0) {
											$i = 0;
											while ($roww = mysqli_fetch_array($resultt)) {
												$i++;
										?>
												<tr>
													<td><?php echo $i; ?></td>
													<td>
														<?php
														$cc = $roww['select_cat'];
														$auth = "select * from eltra_category WHERE id='$cc'";
														//echo $lnnnk;
														$au = mysqli_query($link, $auth);
														$o = mysqli_fetch_array($au);
														$cccttt = $o['category'];
														echo $cccttt;
														?>
													</td>
													<td><?php echo $roww['sub_cat']; ?></td>
													<td>
														<?php
														if ($roww['file'] == "") {
														?>
															<img src="no_pic.jpg" style="height: 30px; width: 30px;">
														<?php
														} else {
														?>
															<img src="<?php echo $roww['file']; ?>" style="width: 50px;">
														<?php
														}
														?>
													</td>
													<td>
														<a href="edit_sub_cat.php?id=<?= $roww['id']; ?>" class="btn btn-icon btn-xs btn-success mr-1">
															Update
														</a>
														<form method="post" enctype="multipart/form-data">
															<input type="hidden" value="<?php echo $row['id']; ?>" name="id">
															<input type="submit" class="btn btn-danger" name="Apply" value="Delete" style="padding: 0px 10px;">
														</form>
													</td>
												</tr>
										<?php
											}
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