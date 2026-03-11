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
                <li class="active">Edit Teacher</li>
            </ol>
        </div>
        <div class="container-widget">
            <div class="row">
                <div class="col-md-12">
                   
                    <div class="panel panel-default">
                        <div class="panel-title">Edit Teacher</div>
                        <div class="panel-body">
                            <form method="post" action="{{ route('admin.staff.update', $staff->id) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-8 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Teacher Name</label>
                                        <input type="text" class="form-control" name="title" value="{{ $staff->title }}">
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Teacher Image</label>
                                        <input type="file" class="form-control" name="file"
                                            accept="image/png, image/jpeg">
                                            <img src="{{ asset('Upload/' . $staff->file) }}" alt="">
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Qualification</label>
                                        <input type="text" class="form-control" name="education" value="{{ $staff->education }}">
                                    </div>
                                </div>
                                <div class="col-md-12 col-xs-12">
                                    <input type="submit" class="btn btn-default" value="Submit">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('.summernote').summernote();
    });
</script>
