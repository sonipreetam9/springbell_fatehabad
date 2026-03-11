<?php
include 'header_top.php';
?>

<style>
    .note-editor.note-frame.panel.panel-default {
        padding: 0px;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.css" rel="stylesheet">

<?php

$result = mysqli_query($link, "select * from eltra_application order by id desc");
?>

<div class="content">
    <div class="page-header">
        <ol class="breadcrumb">
            <li><a href="index.php">Dashboard</a></li>
            <li class="active">Applications</li>
        </ol>
    </div>
    <div class="container-padding container-widget">
        <div class="row">
            <!-- Start Panel -->
            <div class="col-md-12">
                <div class="row">
                    <?php
                    if (mysqli_num_rows($result) < 3) {
                    ?>
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-title">
                                Add Application
                            </div>
                            <div class="panel-body">
                                <?php
                                if (isset($_POST["btnsave"])) {

                                    $application = mysqli_real_escape_string($link, $_REQUEST['application']);
                                    $short_about = mysqli_real_escape_string($link, $_REQUEST['short_about']);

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


                                    $queryy = "insert into eltra_application (application,short_about,long_about1,file) 
                                    values('$application','$short_about','$long_about1','$service_file1')";
                                    //echo $queryy;
                                    $result = mysqli_query($link, $queryy);
                                    if (mysqli_affected_rows($link)) {
                                ?>
                                        <div class="alert alert-success bg-success text-white" role="alert">Application added successfully.</div>
                                    <?php

                                    } else {
                                    ?>
                                        <div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>
                                <?php
                                    }
                                }
                                ?>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="col-md-8 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Application Name</label>
                                            <input type="text" class="form-control" name="application" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Application Image</label>
                                            <input type="file" class="form-control" name="service_file1" required="">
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
                                            <textarea class="summernote" name="long_about1" rows="5" class="form-control" required=""></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-xs-12">
                                        <input type="submit" class="btn btn-default" name="btnsave" value="SAVE">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php
                    }
                    ?>
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-title">
                                All Applications
                            </div>
                            <div class="panel-body table-responsive">
                                <?php
                                if (isset($_POST["Apply"])) {
                                    $bill = $_POST['id'];
                                    $result = mysqli_query($link, "DELETE FROM eltra_application where id=$bill ");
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
                                            <th>Sr.</th>
                                            <th>Application</th>
                                            <th>Image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (mysqli_num_rows($result) > 0) {
                                            $i = 0;
                                            while ($row = mysqli_fetch_array($result)) {
                                                $i++;
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $row['application']; ?></td>
                                                    <td>
                                                        <?php
                                                        if ($row['file'] == "") {
                                                        ?>
                                                            <img src="no_pic.jpg" style="height: 30px; width: 30px;">
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <img src="<?php echo $row['file']; ?>" style="width: 50px;">
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <a href="edit_application.php?id=<?= $row['id']; ?>" class="btn btn-icon btn-xs btn-success mr-1">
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

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('.summernote').summernote();
    });
</script>