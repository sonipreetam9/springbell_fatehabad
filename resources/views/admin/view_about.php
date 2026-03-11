<?php
include 'header_top.php'; // Include your header file which presumably includes database connection and other necessary resources
include 'db_connect.php';
// Check if 'id' is set in the URL
if (isset($_GET['id'])) {
  $id = $_GET['id'];

  // Fetch about data based on the provided ID
  $query = "SELECT * FROM eltra_about WHERE id=?";
  $stmt = mysqli_prepare($link, $query);
  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if ($result) {
    $dataq = mysqli_fetch_assoc($result);
  } else {
    die("Error fetching data: " . mysqli_error($link));
  }

  mysqli_stmt_close($stmt);
} else {
  die("ID parameter is missing.");
}
?>
<div class="content">
  <div class="page-header">
    <ol class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li class="active">View About</li>
    </ol>
  </div>
  <div class="container-padding container-widget">
    <div class="row">
      <div class="col-md-8">
        <div class="panel panel-default">
          <div class="panel-title">
            View About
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
                  <td><?php echo $dataq['title']; ?></td>
                </tr>
                <!-- <tr>
                  <th scope="row">Short About</th>
                  <td><?php echo $dataq['short_about']; ?></td>
                </tr> -->
                <tr>
                  <th scope="row">Long About</th>
                  <td><?php echo $dataq['long_about']; ?></td>
                </tr>

              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="panel-body">
          <?php
          if (!empty($dataq['image'])) {
            // Check if the image path is accessible
            $imagePath = htmlspecialchars($dataq['image']);
            if (file_exists($imagePath)) {
              echo '<img src="' . $imagePath . '" style="width: 100%;" />';
            } else {
              echo "Image not found";
            }
          } else {
            echo "No image uploaded";
          }
          ?>
        </div>

      </div>

      <!-- <div class="col-md-6">
        <div class="panel panel-default">
          <div class="panel-title">
            Long About
          </div>
          <div class="panel-body">
            <?= htmlspecialchars(($dataq['long_about'])); ?>
          </div>
        </div>
      </div> -->
    </div>
  </div>
</div>
<?php
include 'footer.php'; // Include your footer file
?>