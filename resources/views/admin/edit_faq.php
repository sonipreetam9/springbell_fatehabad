<?php
include 'header_top.php';
$id = $_GET['id'];
$sel = mysqli_query($link, "SELECT * FROM eltra_faq WHERE id='$id'");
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
			<li class="active">Edit Faq</li>
		</ol>
	</div>
	<div class="container-padding container-widget">
		<div class="row">
			<div class="col-md-12">
				<div class="panel panel-default">
					<div class="panel-title">
						Edit Faq
					</div>
					<?php
					if (isset($_POST["btnsave"])) {
						$question = mysqli_real_escape_string($link, $_POST['question']);
						$answer = mysqli_real_escape_string($link, $_POST['answer']);

						// Corrected query to update existing record
						$query = "UPDATE eltra_faq SET question='$question', answer='$answer' WHERE id='$id'";
						$result = mysqli_query($link, $query);

						if ($result) {
							echo '<div class="alert alert-success bg-success text-white" role="alert">Updated successfully.</div>';
						} else {
							echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>';
						}
					}
					?>


					<div class="panel-body">
						<form method="post" action="" enctype="multipart/form-data">
							<div class="col-md-12 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Question</label>
									<input type="text" class="form-control" name="question"
										value="<?php echo $dataq['question']; ?>">
								</div>
							</div>
							<div class="col-md-12 col-xs-12">
								<div class="form-group">
									<label for="input1" class="form-label">Answer</label>
									<textarea class="summernote"
										name="answer"><?php echo $dataq['answer']; ?></textarea>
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
	$(document).ready(function () {
		$('.summernote').summernote();
	});
</script>
<script>
	$(document).ready(function () {

		$('#example0').DataTable();

	});
</script>
<script>
	$(document).ready(function () {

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
			success: function (data) {
				$("#e1w").html("");
				$("#e1w").append("<option value='0' > No Sub_category </option> ");
				$.each(data, function (i, val) {
					var result = '<option value="' + val.id + '">' + val.sub_cat + '</option>';
					$("#e1w").append(result);
				});

			}
		});
	}
</script>