@extends('admin.layouts.header')
@section('content')
    <div class="content">
        <div class="page-header">
            <ol class="breadcrumb">
                <li><a href="index.php">Dashboard</a></li>
                <li class="active">All List</li>
            </ol>
        </div>
        <div class="container-padding container-widget">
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
                            All List
                        </div>
                        <div class="panel-body table-responsive">

                            <table id="myTable" class="table display">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 0;
                                    @endphp
                                    @foreach ($blogs as $blog)
                                        @php
                                            $i++;
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $blog->type }}</td>
                                            <td>{{ $blog->title }}</td>
                                            <td>
                                                <img src="{{ asset('Upload/' . $blog->file) }}"
                                                    style="height: 50px; width: 50px;">
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.blog.detail', $blog->id) }}"
                                                    class="btn btn-info btn-xs edit"><i class="fa fa-edit"></i>
                                                    Edit</a>
                                                <form method="post" action="{{ route('admin.blog.delete', $blog->id) }}"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" value="" name="id">
                                                    <input type="submit" class="btn btn-danger" value="Delete"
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
