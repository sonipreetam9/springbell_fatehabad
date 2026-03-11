<?php
include 'header_top.php';
$id = $_GET['id'];
$lnnnk = "SELECT * FROM products WHERE id='$id'";
$sel = mysqli_query($link, $lnnnk);$dataq = mysqli_fetch_array($sel);
?>
<div class="content">
  <div class="page-header">
    <ol class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li class="active">View Product</li>
    </ol>
  </div>
  <div class="container-padding container-widget">
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-title">
            View Product
          </div>
          <div class="panel-body">
            <table class="table table-bordered table-striped">
              <colgroup>
                <col class="col-xs-2">
                <col class="col-xs-7">
              </colgroup>
              <tbody>
                <tr>
                  <th scope="row">TITLE:-</th>
                  <td><?php echo $dataq['name'];  ?></td>
                </tr>
                <tr>
                  <th scope="row">Price:-</th>
                  <td><?php echo $dataq['price']; ?></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-title">
            Description
          </div>
          <div class="panel-body">
            <?php echo $dataq['description']; ?>
          </div>
        </div>
      </div>
      <div class="col-md-2">
        <div class="panel panel-default">
          <div class="panel-title">
            Image 1
          </div>
          <div class="panel-body">
            <?php if ($dataq['image']) : ?>
              <img src="uploads/<?php echo $dataq['image']; ?>" alt="Image 1" width="100%">
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="col-md-2">
        <div class="panel panel-default">
          <div class="panel-title">
            Image 2
          </div>
          <div class="panel-body">
            <?php if ($dataq['image2']) : ?>
              <img src="uploads/<?php echo $dataq['image2']; ?>" alt="Image 1" width="100%">
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="col-md-2">
        <div class="panel panel-default">
          <div class="panel-title">
            Image 3
          </div>
          <div class="panel-body">
            <?php if ($dataq['image3']) : ?>
              <img src="uploads/<?php echo $dataq['image3']; ?>" alt="Image 1" width="100%">
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
include 'footer.php';
?>
<script>
  $(document).ready(function() {
    $('#example0').DataTable();
  });
</script>