<?php
include 'header_top.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Create the delete query
    $query = "DELETE FROM order_sample WHERE id = $id";

    // Execute the query
    if (mysqli_query($link, $query)) {
        header("Location: contact_form.php?status=success");
    } else {
        header("Location: contact_form.php?status=error");
    }

    exit();
}
?>
<div class="content">
    <div class="page-header">
        <ol class="breadcrumb">
            <li><a href="index.php">Dashboard</a></li>
            <li class="active">Sample Order</li>
        </ol>
    </div>
    <div class="container-padding container-widget">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-title">
                        Sample Order
                    </div>
                    <div class="panel-body table-responsive">
                        <?php
                        if (isset($_GET['status'])) {
                            if ($_GET['status'] == 'success') {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Delete successfully.</div>';
                            } elseif ($_GET['status'] == 'error') {
                                echo '<div class="alert alert-danger" role="alert">Error.</div>';
                            }
                        }
                        ?>
                        <table id="example0" class="table display">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Company Name</th>
                                    <th>Company Person</th>
                                    <th>Contact Address</th>
                                    <th>Post Code</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($link, "SELECT * FROM order_sample ORDER BY id DESC");
                                $i = 0;
                                while ($row = mysqli_fetch_array($result)) {
                                    $i++;
                                    ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['comp_name']; ?></td>
                                        <td><?php echo $row['comp_person']; ?></td>
                                        <td><?php echo $row['address']; ?></td>
                                        <td><?php echo $row['post_code']; ?></td>
                                        <td><?php echo $row['phone']; ?></td>
                                        <td><?php echo $row['email']; ?></td>
                                        <td><?php echo $row['message']; ?></td>
                                        <td>
                                            <a href="contact_form.php?id=<?php echo $row['id']; ?>"
                                                class="btn btn-danger btn-xs"
                                                onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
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
<script src="js/jquery.min.js"></script>
<script src="js/datatables/datatables.min.js"></script>
<script>
    $(document).ready(function () {
        $('#example0').DataTable();
    });
</script>