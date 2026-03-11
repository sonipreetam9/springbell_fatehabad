<?php
include 'header_top.php';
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
            <li class="active">FAQ</li>
        </ol>
    </div>
    <div class="container-widget">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-title">
                        Add FAQ
                    </div>
                    <div class="panel-body">
                        <?php
                        if (isset($_POST["btnsave"])) {
                            $question = mysqli_real_escape_string($link, $_POST['question']);
                            $answer = mysqli_real_escape_string($link, $_POST['answer']);
                            
                            // Adjust the query to include only question and answer fields
                            $query = "INSERT INTO eltra_faq (question, answer) VALUES ('$question', '$answer')";
                            $result = mysqli_query($link, $query);

                            if ($result) {
                                echo '<div class="alert alert-success bg-success text-white" role="alert">Added successfully.</div>';
                            } else {
                                echo '<div class="alert alert-danger bg-danger text-white mb-0" role="alert">Try again.</div>';
                            }
                        }
                        ?>

                        <form method="post">
                            <div class="col-md-12 col-xs-12">
                                <div class="form-group">
                                    <label for="question" class="form-label">Question</label>
                                    <input type="text" class="form-control" name="question" required>
                                </div>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <div class="form-group">
                                    <label for="answer" class="form-label">Answer</label>
                                    <textarea class="form-control summernote" id="answer" name="answer" required></textarea>
                                </div>
                            </div>
                            <div class="col-md-12 col-xs-12">
                                <input type="submit" class="btn btn-default" name="btnsave" value="Submit">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-padding container-widget">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-title">
                        All FAQs
                    </div>
                    <div class="panel-body table-responsive">
                        <?php
                        if (isset($_POST["Apply"])) {
                            $bill = $_POST['id'];
                            $result = mysqli_query($link, "DELETE FROM eltra_faq WHERE id=$bill");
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
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($link, "SELECT * FROM eltra_faq ORDER BY id DESC");
                                $i = 0;
                                while ($row = mysqli_fetch_array($result)) {
                                    $i++;
                                ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $row['question']; ?></td>
                                        <td><?php echo $row['answer']; ?></td>
                                        <td>
                                            <a href="edit_faq.php?id=<?= $row['id']; ?>" class="btn btn-info btn-xs edit"><i class="fa fa-edit"></i> Edit</a>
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
