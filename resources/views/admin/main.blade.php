@extends('admin.layouts.header')
@section('content')
    <div class="content">
        <div class="page-header">
            <ol class="breadcrumb">
                <li><a href="index.php">Dashboard</a></li>
                <li class="active">Main</li>
            </ol>
        </div>
        <div class="container-widget">
            <div class="row">
                <div class="col-md-3">
                    <div class="card-counter primary">
                        <i class="fa fa-code-fork"></i>
                        <span class="count-numbers">0</span>
                        <span class="count-name">Total</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-counter danger">
                        <i class="fa fa-ticket"></i>
                        <span class="count-numbers">0</span>
                        <span class="count-name">Total Categories</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-counter success">
                        <i class="fa fa-database"></i>
                        <span class="count-numbers">0</span>
                        <span class="count-name">Sub Categories</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-counter danger">
                        <i class="fa fa-file"></i>
                        <span class="count-numbers">0</span>
                        <span class="count-name">Active Products</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12">
                    <div class="panel panel-widget">
                        <div class="panel-title">
                            Recent Products
                        </div>
                        <div class="panel-body table-responsive">
                            <table id="myTable" class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Category</th>
                                        <th>Sub Category</th>
                                        <th>Title</th>
                                        <th>Image</th>
                                        <th>Add Date</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- <tr>
                                        <td>1</td>
                                        <td>
                                            21
                                        </td>
                                        <td>
                                            22
                                        </td>
                                        <td>Title</td>
                                        <td>
                                            <img src="no_pic.jpg" alt="image" style="height: 30px; width: 30px;">
                                        </td>
                                        <td>status</td>

                                    </tr> --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
