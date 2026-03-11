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
                <li><a href="{{ route('admin.main') }}">Dashboard</a></li>
                <li class="active">Update About Details</li>
            </ol>
        </div>
        <div class="container-padding container-widget">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-title">
                            Update About Details
                        </div>
                        <div class="panel-body">
                            <form method="POST" action="{{ route('admin.about.update', $data->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('POST')

                                <div class="col-md-7 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title"
                                            value="{{ $data->title }}">
                                    </div>
                                </div>

                                <div class="col-md-5 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Image</label>
                                        <input type="file" class="form-control" name="file">
                                        <input type="hidden" name="file" value="{{ $data->file }}">
                                        @if ($data->file)
                                            <img src="{{ asset('Upload/' . $data->file) }}" alt="Current Image"
                                                style="max-width: 100px; margin-top: 10px;">
                                        @endif
                                    </div>
                                </div>


                                <div class="col-md-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Short About</label>
                                        <input type="text" class="form-control" name="short_about"
                                            value="{{ $data->short_about }}">
                                    </div>
                                </div>

                                <div class="col-md-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Description</label>
                                        <textarea class="summernote form-control" name="long_about">{{ $data->long_about }}</textarea>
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
@endsection
