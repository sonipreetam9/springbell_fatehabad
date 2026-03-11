<?php
include 'header_top.php';

$id = $_GET['id'];
$sel = mysqli_query($link, "SELECT * FROM eltra_application WHERE id='$id'");
$dataq = mysqli_fetch_array($sel);

?>
<div class="content">
    <div class="page-header">
        <ol class="breadcrumb">
            <li><a href="index.php">Dashboard</a></li>
            <li class="active">Update application</li>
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
                                Update application
                            </div>
                            <div class="panel-body">
                                <?php
                                if (isset($_POST["updt"])) {
                                    $application = mysqli_real_escape_string($link, $_REQUEST['application']);
                                    $short_about = mysqli_real_escape_string($link, $_REQUEST['short_about']);
                                    $titleee = $_POST['long_about1'];
                                    $long_about1 = base64_encode($titleee);

                                    $filepath = mysqli_real_escape_string($link, $_REQUEST['oldfile']);

                                    if (empty($_FILES['service_file1']['tmp_name']) || !is_uploaded_file($_FILES['service_file1']['tmp_name'])) {
                                        $service_file1 = $filepath;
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

                                    $section_category_one_heading = mysqli_real_escape_string($link, $_REQUEST['section_category_one_heading']);
                                    $section_category_one_about = mysqli_real_escape_string($link, $_REQUEST['section_category_one_about']);

                                    $section_category_two_heading = mysqli_real_escape_string($link, $_REQUEST['section_category_two_heading']);
                                    $section_category_two_about = mysqli_real_escape_string($link, $_REQUEST['section_category_two_about']);

                                    $section_category_three_heading = mysqli_real_escape_string($link, $_REQUEST['section_category_three_heading']);
                                    $section_category_three_about = mysqli_real_escape_string($link, $_REQUEST['section_category_three_about']);

                                    $section_category_four_heading = mysqli_real_escape_string($link, $_REQUEST['section_category_four_heading']);
                                    $section_category_four_about = mysqli_real_escape_string($link, $_REQUEST['section_category_four_about']);


                                    $allproductsone = array();
                                    if (!empty($_POST['section_category_one_products'])) {
                                        foreach ($_POST['section_category_one_products'] as $valueone) {
                                            $valueone . ',';
                                            array_push($allproductsone, $valueone);
                                        }
                                    }
                                    $alpone = "";
                                    for ($pone = 0; $pone < count($allproductsone); $pone++) {
                                        $alpone .= $allproductsone[$pone];
                                        if ($pone == count($allproductsone)) {
                                        } else {
                                            $alpone .= ",";
                                        }
                                    }

                                    $allproductstwo = array();
                                    if (!empty($_POST['section_category_two_products'])) {
                                        foreach ($_POST['section_category_two_products'] as $valuetwo) {
                                            $valuetwo . ',';
                                            array_push($allproductstwo, $valuetwo);
                                        }
                                    }
                                    $alptwo = "";
                                    for ($ptwo = 0; $ptwo < count($allproductstwo); $ptwo++) {
                                        $alptwo .= $allproductstwo[$ptwo];
                                        if ($ptwo == count($allproductstwo)) {
                                        } else {
                                            $alptwo .= ",";
                                        }
                                    }


                                    $allproductsthree = array();
                                    if (!empty($_POST['section_category_three_products'])) {
                                        foreach ($_POST['section_category_three_products'] as $valuethree) {
                                            $valuethree . ',';
                                            array_push($allproductsthree, $valuethree);
                                        }
                                    }
                                    $alpthree = "";
                                    for ($pthree = 0; $pthree < count($allproductsthree); $pthree++) {
                                        $alpthree .= $allproductsthree[$pthree];
                                        if ($pthree == count($allproductsthree)) {
                                        } else {
                                            $alpthree .= ",";
                                        }
                                    }

                                    $allproductsfour = array();
                                    if (!empty($_POST['section_category_four_products'])) {
                                        foreach ($_POST['section_category_four_products'] as $valuefour) {
                                            $valuefour . ',';
                                            array_push($allproductsfour, $valuefour);
                                        }
                                    }
                                    $alpfour = "";
                                    for ($pfour = 0; $pfour < count($allproductsfour); $pfour++) {
                                        $alpfour .= $allproductsfour[$pfour];
                                        if ($pfour == count($allproductsfour)) {
                                        } else {
                                            $alpfour .= ",";
                                        }
                                    }


                                    $adasdf = "update eltra_application set application='$application', file='$service_file1', short_about='$short_about', long_about1='$long_about1', 
                                    section_category_one_heading='$section_category_one_heading', section_category_one_about='$section_category_one_about', section_category_one_products='$alpone', 
                                    section_category_two_heading='$section_category_two_heading', section_category_two_about='$section_category_two_about', section_category_two_products='$alptwo', 
                                    section_category_three_heading='$section_category_three_heading', section_category_three_about='$section_category_three_about', section_category_three_products='$alpthree', 
                                    section_category_four_heading='$section_category_four_heading', section_category_four_about='$section_category_four_about', section_category_four_products='$alpfour'  where id=$id ";
                                    //echo $adasdf;
                                    $result = mysqli_query($link, $adasdf);
                                    if ($result) {
                                ?>
                                        <div class="alert alert-success bg-success text-white" role="alert">Category Updated successfully.</div>
                                    <?php
                                    } else {
                                    ?>
                                        <p class="label label-danger"> Error. </p>
                                <?php
                                    }
                                }
                                ?>

                                <form method="post" enctype="multipart/form-data">
                                    <div class="col-md-8 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Application name</label>
                                            <input type="text" class="form-control" name="application" value="<?php echo $dataq['application']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Application Image</label>
                                            <input type="file" class="form-control" name="service_file1">
                                            <input type="hidden" name="oldfile" value="<?php echo $dataq['file']; ?>" />
                                            <?php
                                            if ($dataq['file'] == "") {
                                            ?>
                                                <img src="no_pic.jpg" style="height: 30px; width: 30px;">
                                            <?php
                                            } else {
                                            ?>
                                                <img src="<?php echo $dataq['file']; ?>" style="height: 50px; margin-top: 20px;">
                                            <?php
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Short Description</label>
                                            <input type="text" class="form-control" name="short_about" value="<?php echo $dataq['short_about']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Long Description</label>
                                            <textarea name="long_about1" rows="5" class="form-control"><?= base64_decode($dataq['long_about1']); ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <hr>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category One Heading</label>
                                            <input type="text" class="form-control" name="section_category_one_heading" value="<?php echo $dataq['section_category_one_heading']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category One About</label>
                                            <textarea name="section_category_one_about" rows="3" class="form-control"><?php echo $dataq['section_category_one_about']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category One Choose Products</label><br>
                                            <div class="row" style="height: 200px; overflow-y: auto;">
                                                <?php
                                                $resultdd = mysqli_query($link, "select * from eltra_products");
                                                while ($rowd = mysqli_fetch_array($resultdd)) {
                                                    $al = $dataq['section_category_one_products'];
                                                    $mark = explode(",", $al);
                                                ?>
                                                    <div class="col-md-4">
                                                        <input type="checkbox" class="categories_input" name="section_category_one_products[]" id="name_one_<?php echo $rowd['id']; ?>" value="<?php echo $rowd['id']; ?>" style="height: auto;" <?php
                                                                                                                                                                                                                                                foreach ($mark as $out) {
                                                                                                                                                                                                                                                    if ($out == $rowd['id']) {
                                                                                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                ?>>
                                                        <label for="name_one_<?php echo $rowd['id']; ?>"> <?php echo base64_decode($rowd['title']); ?></label>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <hr>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category Two Heading</label>
                                            <input type="text" class="form-control" name="section_category_two_heading" value="<?php echo $dataq['section_category_two_heading']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category Two About</label>
                                            <textarea name="section_category_two_about" rows="3" class="form-control"><?php echo $dataq['section_category_two_about']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category Two Choose Products</label><br>
                                            <div class="row" style="height: 200px; overflow-y: auto;">
                                                <?php
                                                $resultdd = mysqli_query($link, "select * from eltra_products");
                                                while ($rowd = mysqli_fetch_array($resultdd)) {
                                                    $al2 = $dataq['section_category_two_products'];
                                                    $mark2 = explode(",", $al2);
                                                ?>
                                                    <div class="col-md-4">
                                                        <input type="checkbox" class="categories_input" name="section_category_two_products[]" id="name_two_<?php echo $rowd['id']; ?>" value="<?php echo $rowd['id']; ?>" style="height: auto;" <?php
                                                                                                                                                                                                                                                foreach ($mark2 as $out) {
                                                                                                                                                                                                                                                    if ($out == $rowd['id']) {
                                                                                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                ?>>
                                                        <label for="name_two_<?php echo $rowd['id']; ?>"> <?php echo base64_decode($rowd['title']); ?></label>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <hr>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category Three Heading</label>
                                            <input type="text" class="form-control" name="section_category_three_heading" value="<?php echo $dataq['section_category_three_heading']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category Three About</label>
                                            <textarea name="section_category_three_about" rows="3" class="form-control"><?php echo $dataq['section_category_three_about']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category One Choose Products</label><br>
                                            <div class="row" style="height: 200px; overflow-y: auto;">
                                                <?php
                                                $resultdd = mysqli_query($link, "select * from eltra_products");
                                                while ($rowd = mysqli_fetch_array($resultdd)) {
                                                    $al3 = $dataq['section_category_three_products'];
                                                    $mark3 = explode(",", $al3);
                                                ?>
                                                    <div class="col-md-4">
                                                        <input type="checkbox" class="categories_input" name="section_category_three_products[]" id="name_three_<?php echo $rowd['id']; ?>" value="<?php echo $rowd['id']; ?>" style="height: auto;" <?php
                                                                                                                                                                                                                                                foreach ($mark3 as $out) {
                                                                                                                                                                                                                                                    if ($out == $rowd['id']) {
                                                                                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                ?>>
                                                        <label for="name_three_<?php echo $rowd['id']; ?>"> <?php echo base64_decode($rowd['title']); ?></label>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <hr>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category Four Heading</label>
                                            <input type="text" class="form-control" name="section_category_four_heading" value="<?php echo $dataq['section_category_four_heading']; ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category Four About</label>
                                            <textarea name="section_category_four_about" rows="3" class="form-control"><?php echo $dataq['section_category_four_about']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Section Category Four Choose Products</label><br>
                                            <div class="row" style="height: 200px; overflow-y: auto;">
                                                <?php
                                                $resultdd = mysqli_query($link, "select * from eltra_products");
                                                while ($rowd = mysqli_fetch_array($resultdd)) {
                                                    $al4 = $dataq['section_category_four_products'];
                                                    $mark4 = explode(",", $al4);
                                                ?>
                                                    <div class="col-md-4">
                                                        <input type="checkbox" class="categories_input" name="section_category_four_products[]" id="name_four_<?php echo $rowd['id']; ?>" value="<?php echo $rowd['id']; ?>" style="height: auto;" <?php
                                                                                                                                                                                                                                                foreach ($mark4 as $out) {
                                                                                                                                                                                                                                                    if ($out == $rowd['id']) {
                                                                                                                                                                                                                                                        echo "checked";
                                                                                                                                                                                                                                                    }
                                                                                                                                                                                                                                                }
                                                                                                                                                                                                                                                ?>>
                                                        <label for="name_four_<?php echo $rowd['id']; ?>"> <?php echo base64_decode($rowd['title']); ?></label>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-xs-12">
                                        <input type="submit" name="updt" class="btn btn-success" value="Update">
                                    </div>
                                    <div class="col-md-6 col-xs-12">
                                        <button type="button" class="btn btn-danger" data-dismiss="modal" style="float: right">Close</button>
                                    </div>
                                </form>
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