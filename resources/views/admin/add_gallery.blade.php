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
                <li class="active">Add Gallery</li>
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
                        <div class="panel-title">
                            Add Gallery Images
                        </div>
                        <div class="panel-body">
                            <form method="post" action="{{ route('admin.add.gallery') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-12 col-xs-12">
                                    <div class="form-group">
                                        <label for="image" class="form-label">Gallery Image</label>
                                        <input type="file" class="form-control" name="file"
                                            accept="image/png, image/jpeg, image/webp" required>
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
                            All Images
                        </div>
                        <div class="panel-body table-responsive">
                            <table id="myTable" class="table display">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Gallery Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 0;
                                    @endphp
                                    @foreach ($gallery as $show)
                                        @php
                                            $i++;
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>
                                                <img src="{{ asset('Upload/' . $show->file) }}"
                                                    style="max-width: 50px; height: 50px;">
                                            </td>
                                            <td>
                                                <form method="post" action="{{ route('admin.delete.gallery', $show->id) }}"
                                                    enctype="multipart/form-data" style="display:inline;">
                                                    @csrf
                                                    @method('Delete')
                                                    <input type="hidden" value="" name="id">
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
