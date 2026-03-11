<?php
include 'header_top.php';

function sanitize($link, $data)
{
	return mysqli_real_escape_string($link, trim($data));
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

$service = [
	'short_name' => '',
	'course_name' => '',
	'course_code' => '',
	'duration' => '',
	'eligibility' => '',
	'reg_fee' => '',
	'exam_fee' => '',
	'course_fee' => '',
	'centre_fee' => '',
	'student_fee' => '',

	'description' => '',
	'image' => '',
	// 'image2' => '',
	// 'image3' => ''
];

// Fetch existing service data if editing
if ($id) {
	$query = "SELECT * FROM eltra_project WHERE id = $id";
	$result = mysqli_query($link, $query);
	if ($result && mysqli_num_rows($result) > 0) {
		$service = mysqli_fetch_assoc($result);
	} else {
		echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Project not found.</div>';
		exit; // Stop further execution
	}
}

if (isset($_POST["btnsave"])) {
	$short_name = sanitize($link, $_POST['short_name']);
	$course_name = sanitize($link, $_POST['course_name']);
	$course_code = sanitize($link, $_POST['course_code']);
	$duration = sanitize($link, $_POST['duration']);
	$eligibility = sanitize($link, $_POST['eligibility']);
	$reg_fee = sanitize($link, $_POST['reg_fee']);
	$exam_fee = sanitize($link, $_POST['exam_fee']);
	$course_fee = sanitize($link, $_POST['course_fee']);
	$centre_fee = sanitize($link, $_POST['centre_fee']);
	$student_fee = sanitize($link, $_POST['student_fee']);
	$description = sanitize($link, $_POST['description']);

	// Prepare array to hold image names
	$images = [];

	// Array of image fields
	$imageFields = [
		"image",
		"image2",
		"image3",
	];

	foreach ($imageFields as $imageField) {
		if (!empty($_FILES[$imageField]['tmp_name']) && is_uploaded_file($_FILES[$imageField]['tmp_name'])) {
			$imageName = $_FILES[$imageField]['name'];
			$ran = rand(9999999, 99999999999);
			$imageNewName = $ran . $imageName;
			$target = "uploads/" . $imageNewName;

			if (move_uploaded_file($_FILES[$imageField]['tmp_name'], $target)) {
				$images[$imageField] = $imageNewName;
			}
		}
	}
	if ($id) {
		$query = "UPDATE eltra_project SET 
                    short_name = '$short_name',
                    course_name = '$course_name',
                    course_code = '$course_code',
                    duration = '$duration',
                    eligibility = '$eligibility',
                    reg_fee = '$reg_fee',
                    exam_fee = '$exam_fee',
                    course_fee = '$course_fee',
                    centre_fee = '$centre_fee',
                    student_fee = '$student_fee',
                    student_fee = '$student_fee',
                    description = '$description'";

		foreach ($images as $key => $value) {
			$query .= ", $key = '$value'";
		}

		$query .= " WHERE id = $id";
	} else {
		// Insert new service
		$query = "INSERT INTO eltra_project 
                    (short_name, course_name, course_code, duration, eligibility, reg_fee, exam_fee, course_fee, centre_fee, student_fee, description";

		// Add image fields to query if images were uploaded
		if (!empty($images)) {
			$query .= ", " . implode(", ", array_keys($images));
		}

		$query .= ") VALUES ($short_name', '$course_name', '$course_code', '$duration', '$eligibility', '$reg_fee', '$exam_fee', '$course_fee', '$centre_fee', '$student_fee', '$description'";

		// Add image values to query if images were uploaded
		if (!empty($images)) {
			$query .= ", '" . implode("', '", $images) . "'";
		}

		$query .= ")";
	}

	if (mysqli_query($link, $query)) {
		if ($id) {
			echo '<div class="alert alert-success bg-success text-white" role="alert">Updated successfully.</div>';
		} else {
			echo '<div class="alert alert-success bg-success text-white" role="alert">Added successfully.</div>';
		}

		header('Location: all_project.php');
		exit;
	} else {
		echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Error: ' . mysqli_error($link) . '</div>';
	}

	mysqli_close($link);
}
?>

<!DOCTYPE html>
<html>

<head>
	<title><?php echo isset($_GET['id']) ? 'Update Service' : 'Add Services'; ?></title>
	<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.css" rel="stylesheet">
	<style>
		.note-editor.note-frame.panel.panel-default {
			padding: 0px;
		}
	</style>
</head>

<body>
	<div class="content">
		<div class="page-header">
			<ol class="breadcrumb">
				<li><a href="index.php">Dashboard</a></li>
				<li class="active"><?php echo isset($_GET['id']) ? 'Update Service' : 'Add Services'; ?></li>
			</ol>
		</div>
		<div class="container-widget">
			<div class="row">
				<div class="col-md-12">
					<div class="panel panel-default">
						<div class="panel-title">
							<?php echo isset($_GET['id']) ? 'Update Service' : 'Add Services'; ?>
						</div>
						<div class="panel-body">
							<form method="post" action="" enctype="multipart/form-data">
								<div class="form-group">
									<label for="image">Image</label>
									<input type="file" class="form-control" id="image" name="image">
									<?php if ($service['image']): ?>
										<img src="uploads/<?php echo $service['image']; ?>" alt="Image " width="100">
									<?php endif; ?>
								</div>
								<div class="form-group">
									<label for="name">Course Name</label>
									<input type="text" class="form-control" id="name" name="course_name"
										value="<?php echo $service['course_name']; ?>" required>
								</div>
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Course Short Name</label>
											<input type="text" class="form-control" id="name" name="short_name"
												value="<?php echo $service['short_name']; ?>" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Course Code</label>
											<input type="text" class="form-control" id="name" name="course_code"
												value="<?php echo $service['course_code']; ?>" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Duration</label>
											<input type="text" class="form-control" id="name" name="duration"
												value="<?php echo $service['duration']; ?>" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Eligibility</label>
											<input type="text" class="form-control" id="name" name="eligibility"
												value="<?php echo $service['eligibility']; ?>" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Course Registration Fee</label>
											<input type="text" class="form-control" id="name" name="reg_fee"
												value="<?php echo $service['reg_fee']; ?>" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Exam Fee</label>
											<input type="text" class="form-control" id="name" name="exam_fee"
												value="<?php echo $service['exam_fee']; ?>" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Course Fee</label>
											<input type="text" class="form-control" id="name" name="course_fee"
												value="<?php echo $service['course_fee']; ?>" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Centre Fee</label>
											<input type="text" class="form-control" id="name" name="centre_fee"
												value="<?php echo $service['centre_fee']; ?>" required>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label for="name">Student Fee</label>
											<input type="text" class="form-control" id="name" name="student_fee"
												value="<?php echo $service['centre_fee']; ?>" required>
										</div>
									</div>
								</div>

								<div class="form-group">
									<label for="description">Description</label>
									<textarea class="form-control" id="description" name="description"
										required><?php echo $service['description']; ?></textarea>
								</div>

								<!-- <div class="form-group">
									<label for="image2">Image 2</label>
									<input type="file" class="form-control" id="image2" name="image2">
									<?php if ($service['image2']): ?>
										<img src="uploads/<?php echo $service['image2']; ?>" alt="Image 2" width="100">
									<?php endif; ?>
								</div>
								<div class="form-group">
									<label for="image3">Image 3</label>
									<input type="file" class="form-control" id="image3" name="image3">
									<?php if ($service['image3']): ?>
										<img src="uploads/<?php echo $service['image3']; ?>" alt="Image 3" width="100">
									<?php endif; ?>
								</div> -->
								<button type="submit" name="btnsave" class="btn btn-primary">Update</button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.js"></script>
	<script>
		$(document).ready(function () {
			$('.summernote').summernote();
		});
	</script>
</body>

</html>

<?php include 'footer.php'; ?>