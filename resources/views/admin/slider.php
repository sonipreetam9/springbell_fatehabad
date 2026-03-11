<?php
include 'header_top.php';
?>
<div class="content">
    <div class="page-header">
        <ol class="breadcrumb">
            <li><a href="index.php">Dashboard</a></li>
            <li class="active">Slider Image</li>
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
                                Add Slider Image
                            </div>
                            <div class="panel-body">
                                <?php
                                if (isset($_POST["btnsave"])) {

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

                                        // $tn = imagecreatetruecolor($width, $height);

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

                                    $queryy = "insert into eltra_slider (file) values('$service_file1')";
                                    //echo $queryy;
                                    $result = mysqli_query($link, $queryy);
                                    if (mysqli_affected_rows($link)) {
                                ?>
                                        <div class="alert alert-success bg-success text-white" role="alert">Slider Image added successfully.</div>
                                    <?php

                                    } else {
                                    ?>
                                        <div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>
                                <?php
                                    }
                                }
                                ?>
                                <form method="post" enctype="multipart/form-data">
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Choose Slider Image</label>
                                            <input type="file" class="form-control" name="service_file1" required="">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <input type="submit" class="btn btn-default" name="btnsave" value="SAVE">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-title">
                                All Slider Images
                            </div>
                            <div class="panel-body table-responsive">
                                <?php
                                if (isset($_POST["delete"])) {
                                    $bill = $_POST['id'];
                                    $sql = "DELETE FROM eltra_slider WHERE id=$bill";
                                    $result = mysqli_query($link, $sql);
                                    if (mysqli_affected_rows($link)) {
                                        header('Location: ' . $_SERVER['PHP_SELF']);
                                    } else {
                                ?>
                                        <div class="alert alert-danger bg-danger text-white mb-0" role="alert">try again.</div>
                                <?php
                                    }
                                }
                                ?>
                                <table id="example0" class="table display">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Image</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = mysqli_query($link, "select * from eltra_slider order by id desc") or die(mysqli_error($link));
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
                                                            <img src="no_pic.jpg" style="height: 30px; width: 30px;">
                                                        <?php
                                                        } else {
                                                        ?>
                                                            <img src="<?php echo $row['file']; ?>" style="height: 50px;">
                                                        <?php
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <form method="post">
                                                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                            <input type="submit" name="delete" value="Delete" class="btn btn-danger btn-xs">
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