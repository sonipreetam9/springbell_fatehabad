@extends('admin.layouts.header')
@section('content')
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
                <li class="active">Edit</li>
            </ol>
        </div>
        <div class="container-padding container-widget">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-title">
                            Edit
                        </div>
                        <div class="panel-body">
                            <form method="post" action="{{ route('admin.rank.student.update', $data->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Type</label>
                                        <input type="text" class="form-control" name="type"
                                            value="{{ $data->type }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-8 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title"
                                            value="{{ $data->title }}">
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Class</label>
                                        <input type="text" class="form-control" name="class"
                                            value="{{ $data->class }}">
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12" id="percentage-field">
                                    <div class="form-group">
                                        <label for="percentage" class="form-label">Percentage</label>
                                        <input type="text" class="form-control" name="percentage"
                                        value="{{ $data->percentage }}">
                                    </div>
                                </div>
                                
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Image</label>
                                        <input type="file" class="form-control" name="image">
                                        <img src="{{ asset('Upload/' . $data->image) }}" height="100" width="150"
                                            alt="image">
                                    </div>
                                </div>
                                <div class="col-md-12 col-xs-12" id="description-field">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Description</label>
                                        <textarea class="summernote form-control" name="description">{{ $data->description }}</textarea>
                                    </div>
                                </div>


                                <div class="col-md-12 col-xs-12">
                                    <input type="submit" class="btn btn-default" value="Update">
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                toggleFields(); // Run on load

                // Add event if type becomes editable later
                document.querySelector('input[name="type"]').addEventListener("change", toggleFields);
            });

            function toggleFields() {
                const type = document.querySelector('input[name="type"]').value;
                const percentageField = document.getElementById('percentage-field');
                const descriptionField = document.getElementById('description-field');

                if (type === 'rank-student') {
                    percentageField.style.display = 'block';
                    descriptionField.style.display = 'none';
                } else if (type === 'alumni-student') {
                    percentageField.style.display = 'none';
                    descriptionField.style.display = 'block';
                } else {
                    percentageField.style.display = 'block';
                    descriptionField.style.display = 'block';
                }
            }
        </script>

        <script>
            function countChar(val) {
                var len = val.value.length;
                if (len >= 200) {
                    val.value = val.value.substring(0, 200);
                } else {
                    $('#charNum').text(200 - len);
                }
            };
        </script>
    </div>
@endsection
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('.summernote').summernote();
    });
</script>
<script>
    $(document).ready(function() {
        $('#example0').DataTable();
    });
</script>
<script>
    $(document).ready(function() {
        $('#example11').DataTable();
    });
</script>
<script>
    function getdata(tid) {
        $.ajax({
            url: "unit.php",
            method: "post",
            data: {
                id: tid
            },
            dataType: "json",
            success: function(data) {
                $("#e1w").html("");
                $("#e1w").append("<option value='0' > No Sub_category </option> ");
                $.each(data, function(i, val) {
                    var result = '<option value="' + val.id + '">' + val.sub_cat + '</option>';
                    $("#e1w").append(result);
                });
            }
        });
    }
</script>
