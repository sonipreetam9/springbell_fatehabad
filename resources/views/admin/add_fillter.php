<?php
include 'header_top.php';
include 'admin/config.php'; // Include the database connection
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
            <li class="active">Add Filter</li>
        </ol>
    </div>
    <div class="container-widget">
        <div class="row">
            <!-- Add Size -->
            <div class="col-md-3">
                <div class="panel panel-default">
                    <div class="panel-title">
                        Add Size
                    </div>
                    <div class="panel-body">
                        <?php
                        if (isset($_POST["btnsave_size"])) {
                            $size = mysqli_real_escape_string($link, $_POST['size']);
                            $query = "INSERT INTO product_size (size) VALUES ('$size')";
                            $result = mysqli_query($link, $query);

                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Added successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>';
                            }
                        }
                        ?>
                        <form method="post" enctype="multipart/form-data">
                            <div class="col-md-12 col-xs-12">
                                <div class="form-group">
                                    <label for="size" class="form-label">Add Size</label>
                                    <input type="text" class="form-control" name="size" required>
                                </div>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <input type="submit" class="btn btn-default" name="btnsave_size" value="Submit">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Add Finishes -->
            <div class="col-md-3">
                <div class="panel panel-default">
                    <div class="panel-title">
                        Add Finishes
                    </div>
                    <div class="panel-body">
                        <?php
                        if (isset($_POST["btnsave_finishes"])) {
                            $finishes = mysqli_real_escape_string($link, $_POST['finishes']);
                            $query = "INSERT INTO product_finishes (finishes) VALUES ('$finishes')";
                            $result = mysqli_query($link, $query);

                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Added successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>';
                            }
                        }
                        ?>
                        <form method="post" enctype="multipart/form-data">
                            <div class="col-md-12 col-xs-12">
                                <div class="form-group">
                                    <label for="finishes" class="form-label">Add Finishes</label>
                                    <input type="text" class="form-control" name="finishes" required>
                                </div>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <input type="submit" class="btn btn-default" name="btnsave_finishes" value="Submit">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Add Thickness -->
            <div class="col-md-3">
                <div class="panel panel-default">
                    <div class="panel-title">
                        Add Thickness
                    </div>
                    <div class="panel-body">
                        <?php
                        if (isset($_POST["btnsave_thickness"])) {
                            $thickness = mysqli_real_escape_string($link, $_POST['thickness']);
                            $query = "INSERT INTO product_thickness (thickness) VALUES ('$thickness')";
                            $result = mysqli_query($link, $query);

                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Added successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>';
                            }
                        }
                        ?>
                        <form method="post" enctype="multipart/form-data">
                            <div class="col-md-12 col-xs-12">
                                <div class="form-group">
                                    <label for="thickness" class="form-label">Add Thickness</label>
                                    <input type="text" class="form-control" name="thickness" required>
                                </div>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <input type="submit" class="btn btn-default" name="btnsave_thickness" value="Submit">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Add Collection -->
            <div class="col-md-3">
                <div class="panel panel-default">
                    <div class="panel-title">
                        Add Collection
                    </div>
                    <div class="panel-body">
                        <?php
                        if (isset($_POST["btnsave_collection"])) {
                            $name = mysqli_real_escape_string($link, $_POST['name']);
                            $query = "INSERT INTO product_collection (name) VALUES ('$name')";
                            $result = mysqli_query($link, $query);

                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Added successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>';
                            }
                        }
                        ?>
                        <form method="post" enctype="multipart/form-data">
                            <div class="col-md-12 col-xs-12">
                                <div class="form-group">
                                    <label for="name" class="form-label">Add Collection</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <input type="submit" class="btn btn-default" name="btnsave_collection" value="Submit">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-padding container-widget">
        <div class="row">
            <div class="col-md-6">
                <div class="panel panel-default">
                    <div class="panel-title">
                        All Sizes
                    </div>
                    <div class="panel-body table-responsive">
                        <?php
                        if (isset($_POST["Apply"])) {
                            $bill = $_POST['id'];
                            $result = mysqli_query($link, "DELETE FROM product_size WHERE id=$bill");
                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Deleted successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Error deleting record.</div>';
                            }
                        }
                        ?>
                        <table id="example0" class="table display">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Size</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($link, "SELECT * FROM product_size ORDER BY id DESC");
                                $i = 0;
                                while ($row = mysqli_fetch_array($result)) {
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo htmlspecialchars($row['size']); ?></td>
                                        <td>
                                            <form method="post" enctype="multipart/form-data" style="display:inline;">
                                                <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                                                <input type="submit" class="btn btn-danger btn-xs" name="Apply" value="Delete" style="padding: 0px 10px;">
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="panel panel-default">
                    <div class="panel-title">
                        All Finishes
                    </div>
                    <div class="panel-body table-responsive">
                        <?php
                        if (isset($_POST["Apply"])) {
                            $bill = $_POST['id'];
                            $result = mysqli_query($link, "DELETE FROM product_finishes WHERE id=$bill");
                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Deleted successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Error deleting record.</div>';
                            }
                        }
                        ?>
                        <table id="example0" class="table display">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Finishes</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($link, "SELECT * FROM product_finishes ORDER BY id DESC");
                                $i = 0;
                                while ($row = mysqli_fetch_array($result)) {
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo htmlspecialchars($row['finishes']); ?></td>
                                        <td>
                                            <form method="post" enctype="multipart/form-data" style="display:inline;">
                                                <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                                                <input type="submit" class="btn btn-danger btn-xs" name="Apply" value="Delete" style="padding: 0px 10px;">
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="panel panel-default">
                    <div class="panel-title">
                        All Thickness
                    </div>
                    <div class="panel-body table-responsive">
                        <?php
                        if (isset($_POST["Apply"])) {
                            $bill = $_POST['id'];
                            $result = mysqli_query($link, "DELETE FROM product_thickness WHERE id=$bill");
                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Deleted successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Error deleting record.</div>';
                            }
                        }
                        ?>
                        <table id="example0" class="table display">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Thickness</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($link, "SELECT * FROM product_thickness ORDER BY id DESC");
                                $i = 0;
                                while ($row = mysqli_fetch_array($result)) {
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo htmlspecialchars($row['thickness']); ?></td>
                                        <td>
                                            <form method="post" enctype="multipart/form-data" style="display:inline;">
                                                <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                                                <input type="submit" class="btn btn-danger btn-xs" name="Apply" value="Delete" style="padding: 0px 10px;">
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="panel panel-default">
                    <div class="panel-title">
                        All Collection
                    </div>
                    <div class="panel-body table-responsive">
                        <?php
                        if (isset($_POST["Apply"])) {
                            $bill = $_POST['id'];
                            $result = mysqli_query($link, "DELETE FROM product_collection WHERE id=$bill");
                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Deleted successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Error deleting record.</div>';
                            }
                        }
                        ?>
                        <table id="example0" class="table display">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Collection</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($link, "SELECT * FROM product_collection ORDER BY id DESC");
                                $i = 0;
                                while ($row = mysqli_fetch_array($result)) {
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                                        <td>
                                            <form method="post" enctype="multipart/form-data" style="display:inline;">
                                                <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                                                <input type="submit" class="btn btn-danger btn-xs" name="Apply" value="Delete" style="padding: 0px 10px;">
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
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
