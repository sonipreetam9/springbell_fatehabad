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
            <li class="active">Add Course</li>
        </ol>
    </div>
    <div class="container-widget">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-title">Add Course</div>
                    <div class="panel-body">
                        <?php
                        if (isset($_POST["btnsave"])) {
                            $editordata = mysqli_real_escape_string($link, $_POST['description']);
                            $short_name = mysqli_real_escape_string($link, $_POST['short_name']);
                            $course_name = mysqli_real_escape_string($link, $_POST['course_name']);
                            $course_code = mysqli_real_escape_string($link, $_POST['course_code']);
                            $duration = mysqli_real_escape_string($link, $_POST['duration']);
                            $eligibility = mysqli_real_escape_string($link, $_POST['eligibility']);
                            $reg_fee = mysqli_real_escape_string($link, $_POST['reg_fee']);
                            $exam_fee = mysqli_real_escape_string($link, $_POST['exam_fee']);
                            $course_fee = mysqli_real_escape_string($link, $_POST['course_fee']);
                            $centre_fee = mysqli_real_escape_string($link, $_POST['centre_fee']);
                            $student_fee = mysqli_real_escape_string($link, $_POST['student_fee']);
                           
                            $service_file1 = null;

                            if (!empty($_FILES['service_file1']['tmp_name']) && is_uploaded_file($_FILES['service_file1']['tmp_name'])) {
                                $image_no = $_FILES['service_file1']['name'];
                                $random_number = rand(9999999, 99999999999);
                                $image_name = $random_number . $image_no;
                                $source = $_FILES['service_file1']['tmp_name'];
                                $target = "uploads/" . $image_name;

                                if (move_uploaded_file($source, $target)) {
                                    $service_file1 = $image_name;
                                    list($width, $height) = getimagesize($target);
                                    $image_info = getimagesize($target);
                                    $tn = imagecreatetruecolor($width, $height);

                                    $image = null; // Initialize the image variable
                                    if ($image_info['mime'] == 'image/jpeg') {
                                        $image = imagecreatefromjpeg($target);
                                    } elseif ($image_info['mime'] == 'image/gif') {
                                        $image = imagecreatefromgif($target);
                                    } elseif ($image_info['mime'] == 'image/png') {
                                        $image = imagecreatefrompng($target);
                                    }

                                    if ($image) {
                                        imagecopyresampled($tn, $image, 0, 0, 0, 0, $width, $height, $width, $height);
                                        if ($image_info['mime'] == 'image/jpeg') {
                                            imagejpeg($tn, $target, 100);
                                        } elseif ($image_info['mime'] == 'image/gif') {
                                            imagegif($tn, $target);
                                        } elseif ($image_info['mime'] == 'image/png') {
                                            imagepng($tn, $target);
                                        }
                                        imagedestroy($image);
                                    }
                                }
                            }

                            $date = date('d-M-Y');
                            $query = "INSERT INTO eltra_project (short_name, course_name, course_code, duration, eligibility, reg_fee, exam_fee, course_fee, centre_fee, student_fee, description, image) VALUES ('$short_name', '$course_name', '$course_code', '$duration', '$eligibility', '$reg_fee', '$exam_fee', '$course_fee', '$centre_fee', '$student_fee',  '$editordata', '$service_file1')";

                            if (mysqli_query($link, $query) && mysqli_affected_rows($link)) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Project added successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>';
                            }
                        }
                        ?>
                        <form method="post" enctype="multipart/form-data">
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Course Image</label>
                                    <input type="file" class="form-control" name="service_file1"
                                        accept="image/png, image/jpeg" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Course code</label>
                                    <input type="text" class="form-control" name="course_code" required>
                                </div>
                            </div>

                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Course Short Name</label>
                                    <input type="text" class="form-control" name="short_name" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Course Name</label>
                                    <input type="text" class="form-control" name="course_name"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Duration</label>
                                    <input type="text" class="form-control" name="duration" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Eligibility</label>
                                    <input type="text" class="form-control" name="eligibility"
                                         required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Course Registration Fee</label>
                                    <input type="text" class="form-control" name="reg_fee" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Exam Fee</label>
                                    <input type="text" class="form-control" name="exam_fee" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Course Fee</label>
                                    <input type="text" class="form-control" name="course_fee" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Centre Fee</label>
                                    <input type="text" class="form-control" name="centre_fee" required>
                                </div>
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Student Fee</label>
                                    <input type="text" class="form-control" name="student_fee" required>
                                </div>
                            </div>

                            <div class="col-md-12 col-xs-12">
                                <div class="form-group">
                                    <label for="input1" class="form-label">Long Description</label>
                                    <textarea class="form-control summernote" name="description" required></textarea>
                                </div>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <input type="submit" class="btn btn-default" name="btnsave" value="Submit">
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
    $(document).ready(function () {
        // Initialize summernote with class selector
        $('.summernote').summernote();
    });
</script>