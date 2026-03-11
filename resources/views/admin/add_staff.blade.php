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
                <li class="active">Add Teacher</li>
            </ol>
        </div>
        <div class="container-widget">
            <div class="row">
                <div class="col-md-12">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    <div class="panel panel-default">
                        <div class="panel-title">Add Teacher</div>
                        <div class="panel-body">
                            <form method="post" action="{{ route('admin.add.staff') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-8 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Teacher Name</label>
                                        <input type="text" class="form-control" name="title" required>
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Teacher Image</label>
                                        <input type="file" class="form-control" name="file"
                                            accept="image/png, image/jpeg" required>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Qualification</label>
                                        <input type="text" class="form-control" name="education" required>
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

        <div class="container-padding container-widget">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        <div class="panel-title">
                            All Teacher Details
                        </div>
                        <div class="panel-body table-responsive">

                            <table id="myTable" class="table display">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Teacher Name</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 0;
                                    @endphp
                                    @foreach ($staff as $show)
                                        @php
                                            $i++;
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $show->title }}</td>
                                            <td>

                                                <img src="{{ asset('Upload/' . $show->file) }}"
                                                    style="max-width: 50px; height: 50px;">

                                            </td>
                                            <td>
                                                <a href="{{ route('admin.edit.staff', $show->id) }}"
                                                    class="btn btn-info btn-xs edit"><i class="fa fa-edit"></i>
                                                    Edit</a>
                                                <form method="post" action="{{ route('admin.staff.delete', $show->id) }}"
                                                    enctype="multipart/form-data" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" value="{{ $show->id }}" name="id">
                                                    <input type="submit" class="btn btn-danger btn-xs" value="Delete"
                                                        style="padding: 0px 10px;">
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>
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
