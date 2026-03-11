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
                <li class="active">Add Rank Student</li>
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
                        <div class="panel-title">Add Rank Student</div>
                        <div class="panel-body">
                            <form method="post" action="{{ route('admin.rank.student.create') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Type</label>
                                        <select class="form-control" name="type" required>
                                            <option name="" id="">Select</option>
                                            <option value="rank-student">Rank Student</option>
                                            <option value="alumni-student">Alumni Student</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Student Name</label>
                                        <input type="text" class="form-control" name="title" required>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Class</label>
                                        <input type="text" class="form-control" name="class" required>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Student Image</label>
                                        <input type="file" class="form-control" name="image"
                                            accept="image/png, image/jpeg" required>
                                    </div>
                                </div>
                                <div class="col-md-6 col-xs-12" id="percentage-field">
                                    <div class="form-group">
                                        <label class="form-label">Percentage</label>
                                        <input type="text" class="form-control" name="percentage">
                                    </div>
                                </div>

                                <div class="col-md-12 col-xs-12" id="description-field" style="display: none;">
                                    <div class="form-group">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control summernote" name="description"></textarea>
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
                            All Top Rank Student
                        </div>
                        <div class="panel-body table-responsive">

                            <table id="myTable" class="table display">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Type</th>
                                        <th>Student Name</th>
                                        <th>Class</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 0;
                                    @endphp
                                    @foreach ($data as $show)
                                        @php
                                            $i++;
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ ucwords(str_replace('-', ' ', $show->type )) }}</td>
                                            <td>{{ $show->title }}</td>
                                            <td>{{ $show->class }}</td>
                                            <td>
                                                <img src="{{ asset('Upload/' . $show->image) }}"
                                                    style="max-width: 50px; height: 50px;">
                                            </td>

                                            <td>
                                                <a href="{{ route('admin.edit.student', $show->id) }}"
                                                    class="btn btn-info btn-xs edit"><i class="fa fa-edit"></i>
                                                    Edit</a>
                                                <form method="post"
                                                    action="{{ route('admin.rank.student.delete', $show->id) }}"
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        toggleFields();
        $('select[name="type"]').change(function() {
            toggleFields();
        });

        function toggleFields() {
            var type = $('select[name="type"]').val();

            if (type === 'rank-student') {
                $('#percentage-field').show();
                $('#description-field').hide();
            } else if (type === 'alumni-student') {
                $('#percentage-field').hide();
                $('#description-field').show();
            } else {
                $('#percentage-field').hide();
                $('#description-field').hide();
            }
        }
    });
</script>
