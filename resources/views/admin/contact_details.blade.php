@extends('admin.layouts.header')
@section('content')
    <div class="content">
        <div class="page-header">
            <ol class="breadcrumb">
                <li><a href="index.php">Dashboard</a></li>
                <li class="active">Contact Form Enquiry</li>
            </ol>
        </div>
        <div class="container-padding container-widget">
            <div class="row">
                <div class="col-md-12">
                    <div class="panel panel-default">
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="panel-title">
                            Contact Form Enquiry
                        </div>
                        <div class="panel-body table-responsive">

                            <table id="myTable" class="table display">
                                <thead>
                                    <tr>
                                        <th>Sr No.</th>
                                        <th>Name</th>
                                        <th>Phone Number</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 0;
                                    @endphp
                                    @foreach ($contact as $contacts)
                                        <tr>
                                            @php
                                                $i++;
                                            @endphp
                                            <td>{{ $i }}</td>
                                            <td>{{ $contacts->name }}</td>
                                            <td>{{ $contacts->phone }}</td>
                                            <td>{{ $contacts->email }}</td>
                                            <td>{{ $contacts->message }}</td>
                                            <td>
                                                <form action="{{ route('contact.delete', $contacts->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this record?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-xs">Delete</button>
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
