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
                <li class="active">Add Mandatory Disclosure Heading</li>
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
                        <div class="panel-title">Add Mandatory Heading</div>
                        <div class="panel-body">
                            <form action="{{ route('admin.mandatory_heading.create') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <!-- Form for Document Information -->
                                <div class="form-section">
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 col-xs-12">
                                    <input type="Submit" class="btn btn-default" value="Submit">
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
                            All About
                        </div>
                        <div class="panel-body table-responsive">
                            <table id="myTable" class="table display">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Title</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 0;
                                    @endphp
                                    @foreach ($data as $dataq)
                                        @php
                                            $i++;
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $dataq->title }}</td>
                                            <td>
                                                {{-- <a href="{{ route('admin.about.update.page', $dataq->id) }}"
                                                    class="btn btn-info btn-xs edit"><i class="fa fa-edit"></i> Update</a> --}}
                                                <form method="POST"
                                                    action="{{ route('admin.mandatory_heading.delete', $dataq->id) }}"
                                                    style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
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
