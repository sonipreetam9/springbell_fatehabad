<?php
include 'header_top.php';
$id = $_GET['id'];
$lnnnk = "SELECT * FROM eltra_products WHERE id='$id'";
//echo $lnnnk;
$sel = mysqli_query($link, $lnnnk);
$dataq = mysqli_fetch_array($sel);
$uuuu = $dataq['cat_id'];
$ss = $dataq['sub_cat_id'];

$auth = "select * from eltra_category WHERE id='$uuuu'";
//echo $lnnnk;
$au = mysqli_query($link, $auth);
$o = mysqli_fetch_array($au);

$afff = "select * from eltra_sub_cat WHERE id='$ss'";
//echo $lnnnk;
$auxdf = mysqli_query($link, $afff);
$ccc = mysqli_fetch_array($auxdf);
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
      <div class="col-md-8">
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
                  <th scope="row">
                    TITLE:-
                  </th>
                  <td><?php echo base64_decode($dataq['title']); ?></td>
                </tr>
                <tr>
                  <th scope="row">
                    CATEGORY:-
                  </th>
                  <td><?= $o['category']; ?></td>
                </tr>
                <tr>
                  <th scope="row">
                    SUB CATEGORY:-
                  </th>
                  <td><?= $ccc['sub_cat']; ?></td>
                </tr>
                <tr>
                  <th scope="row">
                    INSTALLATION MANUAL PDF:-
                  </th>
                  <td>
                    <?php
                    if ($dataq['download'] != "") {
                    ?>
                      Installation Manual PDF Find
                    <?php
                    } else {
                      echo "File not found";
                    }
                    ?>
                  </td>
                </tr>
                <tr>
                  <th scope="row">
                    STATUS:-
                  </th>
                  <td>
                    <?php if ($dataq['status'] == '0') {
                      echo "Active";
                    } else {
                      echo "Inactive";
                    }
                    ?>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

        </div>
      </div>


      <div class="col-md-4">
        <div class="panel panel-default">
          <div class="panel-title">
            Product Image
          </div>
          <div class="panel-body">
            <?php
            if ($dataq['file'] != "") {
            ?>
              <img src="<?php echo $dataq['file']; ?>" style="width: 100%;">
            <?php
            } else {
              echo "File not found";
            }
            ?>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="panel panel-default">
          <div class="panel-title">
            Short Description
          </div>
          <div class="panel-body">
            <?= base64_decode($dataq['editordata']); ?>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="panel panel-default">
          <div class="panel-title">
            Long Description & features
          </div>
          <div class="panel-body">
            <?= base64_decode($dataq['technical']); ?>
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