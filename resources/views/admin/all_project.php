<?php
include 'header_top.php'; // Include database connection
?>

<div class="content">
  <div class="page-header">
    <ol class="breadcrumb">
      <li><a href="index.php">Dashboard</a></li>
      <li class="active">All Products</li>
    </ol>
  </div>
  <div class="container-padding container-widget">
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-title">All Prodects</div>
          <div class="panel-body table-responsive">
            <?php
            if (isset($_POST["Apply"])) {
              $bill = $_POST['id'];
              $result = mysqli_query($link, "DELETE FROM eltra_project WHERE id=$bill");
              if ($result) {
            ?>
                <div class="alert alert-success bg-success text-white" role="alert">Delete successfully.</div>
              <?php
              } else {
              ?>
                <p class="label label-danger">Error.</p>
            <?php
              }
            }
            ?>
            <table id="example0" class="table display">
              <thead>
                <tr>
                  <th>Sr No.</th>
                  <th>Course Short Name</th>
                  <th>Image</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = mysqli_query($link, "SELECT * FROM eltra_project ORDER BY id DESC");
                $i = 0;
                while ($row = mysqli_fetch_array($result)) {
                  $i++;
                ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row['short_name']; ?></td>
                    
                    <td>
                      <?php if (empty($row['image'])) { ?>
                        <img src="/no_pic.jpg" style="height: 30px; width: 30px;">+
                      <?php } else { ?>
                        <img src="uploads/<?php echo $row['image']; ?>" style="width: 50px;">
                      <?php } ?>
                    </td>
                    <td>
                      <a href="edit_service.php?id=<?= $row['id']; ?>" class="btn btn-info btn-xs edit"><i class="fa fa-edit"></i> Edit</a>
                      <!-- <a href="view_service.php?id=<?= $row['id']; ?>" class="btn btn-info btn-xs edit"><i class="fa fa-eye"></i> View Product</a> -->

                      <!-- <?php if ($row['status'] == 1) { // Only show Active button if status is 1 
                      ?>
                        <a href="access_dis.php?id=<?= $row['id']; ?>" class="btn btn-success btn-xs eye">Active</a>
                      <?php } ?> -->

                      <form method="post" enctype="multipart/form-data">
                        <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                        <input type="submit" class="btn btn-danger" name="Apply" value="Delete" style="padding: 0px 10px;">
                      </form>
                    </td>
                  </tr>
                <?php } ?>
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
<script src="js/datatables/datatables.min.js"></script>
<script>
  $(document).ready(function() {
    $('#example0').DataTable();
  });
</script>