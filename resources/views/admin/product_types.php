<?php
include 'header_top.php';
?>
<div class="content">
    <div class="page-header">
        <ol class="breadcrumb">
            <li><a href="index.php">Dashboard</a></li>
            <li class="active">Product Types</li>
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
                                Add Product Types
                            </div>
                            <div class="panel-body">
                                <?php
                                if (isset($_POST["btnsave"])) {
                                    $title = mysqli_real_escape_string($link, $_REQUEST['title']);

                                    $queryy = "insert into products_type (title) values('$title')";
                                    //echo $queryy;
                                    $result = mysqli_query($link, $queryy);
                                    if (mysqli_affected_rows($link)) {
                                ?>
                                        <div class="alert alert-success bg-success text-white" role="alert">Types added successfully.</div>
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
                                            <label for="input1" class="form-label">Products Types</label>
                                            <input type="text" class="form-control" name="title" required="">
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
                                All Product Types
                            </div>
                            <div class="panel-body table-responsive">
                                <?php
                                if (isset($_POST["Apply"])) {
                                    $bill = $_POST['id'];
                                    $result = mysqli_query($link, "DELETE FROM products_type where id=$bill ");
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
                                            <th>Product Types</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $result = mysqli_query($link, "select * from products_type order by id desc");
                                        if (mysqli_num_rows($result) > 0) {
                                            $i = 0;
                                            while ($row = mysqli_fetch_array($result)) {
                                                $i++;
                                        ?>
                                                <tr>
                                                    <td><?php echo $i; ?></td>
                                                    <td><?php echo $row['title']; ?></td>
                                                    <td>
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