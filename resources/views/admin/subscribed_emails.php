<?php
include 'header_top.php';
?>
<div class="content">
  <div class="page-header">
    <ol class="breadcrumb">
      <li><a href="index.php">Dashboard</a></li>
      <li class="active">Subscribed Emails</li>
    </ol>
  </div>
  <div class="container-padding container-widget">
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-default">
          <div class="panel-title">
            Subscribed Emails
          </div>
          <div class="panel-body table-responsive">
            <table id="example0" class="table display">
              <thead>
                <tr>
                  <th>Sr No.</th>
                  <th>Subscribed Emails</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = mysqli_query($link, "select * from eltra_subscribe order by id desc");
                $i = 0;
                while ($row = mysqli_fetch_array($result)) {
                  $i++;
                ?>
                  <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row['mail']; ?></td>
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
<script src="js/datatables/datatables.min.js"></script>
<script>
  $(document).ready(function() {
    $('#example0').DataTable();
  });
</script>