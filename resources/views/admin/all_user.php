<?php
include 'header_top.php';
?>
  <div class="content">

    <!-- Start Page breadcrumb -->
    <div class="page-header">
      <ol class="breadcrumb">
        <li><a href="index.php">Dashboard</a></li>
        <li class="active">All User</li>
      </ol>
    </div>
    <div class="container-padding container-widget">
      <div class="row">
        <div class="col-md-12">
          <div class="panel panel-default">
            <div class="panel-title">
              All User
            </div>
            <div class="panel-body table-responsive">
              <table id="example0" class="table display">
                <thead>
                  <tr>
                    <th>Sr No.</th>
                    <th>Name</th>
                    <th>Phone Number</th>
                    <th>Email</th>
                    <th>Photo</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php

                  $result = mysqli_query($link, "select * from tbl_user order by id desc");
                  if (mysqli_num_rows($result) > 0) {
                    $i = 0;
                    while ($row = mysqli_fetch_array($result)) {
                      $i++;

                  ?>
                      <tr>
                        <td><?php echo $i; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <!-- <td><?php echo $row['utype']; ?></td> -->
                        <td>
                          <?php
                          if ($row['file'] == "") {
                          ?>
                            <img src="no_pic.jpg" style="height: 70px; width: 70px;">
                          <?php
                          } else {
                          ?>
                            <img src="../admin/<?php echo $row['file']; ?>" style="height: 70px; width: 70px;">
                          <?php
                          }
                          ?>
                        </td>
                        <td>
                          <?php
                          if ($row['status'] == 0) {
                          ?>
                            <a href="access_allow.php?id=<?= $row['id']; ?>" class="btn btn-danger eye">Block</a>
                          <?php
                          } else {
                          ?>
                            <a href="access_disallow.php?id=<?= $row['id']; ?>" class="btn btn-success eye">Unblock</a>
                          <?php
                          }
                          ?>

                        </td>
                      </tr>


                  <?php


                    }
                  } else {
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
  <script>
    $(document).ready(function() {
      $('#example0').DataTable();
    });
  </script>
  <script>
    $(document).ready(function() {
      var table = $('#example').DataTable({
        "columnDefs": [{
          "visible": false,
          "targets": 2
        }],
        "order": [
          [2, 'asc']
        ],
        "displayLength": 25,
        "drawCallback": function(settings) {
          var api = this.api();
          var rows = api.rows({
            page: 'current'
          }).nodes();
          var last = null;

          api.column(2, {
            page: 'current'
          }).data().each(function(group, i) {
            if (last !== group) {
              $(rows).eq(i).before(
                '<tr class="group"><td colspan="5">' + group + '</td></tr>'
              );

              last = group;
            }
          });
        }
      });

      // Order by the grouping
      $('#example tbody').on('click', 'tr.group', function() {
        var currentOrder = table.order()[0];
        if (currentOrder[0] === 2 && currentOrder[1] === 'asc') {
          table.order([2, 'desc']).draw();
        } else {
          table.order([2, 'asc']).draw();
        }
      });
    });
  </script>


  <script src="croppie.js"></script>
  <script>
    $(document).ready(function() {

      $image_crop = $('#image_demo').croppie({
        enableExif: true,
        viewport: {
          width: 300,
          height: 300,
          type: 'square' //circle
        },
        boundary: {
          width: 400,
          height: 400
        }
      });

      $('#upload_image').on('change', function() {
        var reader = new FileReader();
        reader.onload = function(event) {
          $image_crop.croppie('bind', {
            url: event.target.result
          }).then(function() {
            console.log('jQuery bind complete');
          });
        }
        reader.readAsDataURL(this.files[0]);
        $('#uploadimageModal').modal('show');
      });

      $('.crop_image').click(function(event) {
        $image_crop.croppie('result', {
          type: 'canvas',
          size: 'viewport'
        }).then(function(response) {
          $.ajax({
            url: "uploads.php",
            type: "POST",
            data: {
              "image": response
            },
            beforeSend: function() {
              // setting a timeout
              $("#upbtn").text('Uploading...');
            },
            success: function(data) {
              $('#uploadimageModal').modal('hide');
              $("#image_path").val(data);
              $img = '<img src="' + data + '" class="img-thumbnail">';
              $('#uploaded_image').html($img);
            }
          });
        })
      });

    });
  </script>