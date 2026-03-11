@extends('admin.layouts.header')
@section('content')
    <style>
        .note-editor.note-frame.panel.panel-default {
            padding: 0px;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 26px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 20px;
            width: 20px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #0d6efd;
            /* Bootstrap primary */
        }

        input:checked+.slider:before {
            transform: translateX(24px);
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.css" rel="stylesheet">
    <div class="content">
        <div class="page-header">
            <ol class="breadcrumb">
                <li><a href="index.php">Dashboard</a></li>
                <li class="active">Add Mandatory Disclosure Content</li>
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
                        <div class="panel-title">Edit Mandatory Disclosure Content</div>
                        <div class="panel-body">
                            <form action="{{ route('admin.mandatory_disclosure_content.update', $data->id) }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Mandatory Heading</label>
                                        <input type="text" class="form-control" name="mandatory_heading"
                                            value="{{ $data->heading->title ?? 'N/A' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-md-8 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title"
                                            value="{{ $data->title }}" required>
                                    </div>
                                </div>
                                @if ($data->pdf == 1)
                                    <!-- PDF Upload Field -->
                                    <div class="col-md-12 col-xs-12" style="{{ isset($data->pdf_link) }}">
                                        <div class="form-group">
                                            <label for="pdf_file" class="form-label">Upload PDF</label>
                                            @if (isset($data->pdf_link))
                                                <p><a href="{{ asset($data->pdf_link) }}" target="_blank">View
                                                        Current PDF</a></p>
                                            @endif
                                            <input type="file" class="form-control" name="pdf_link" id="pdf_file"
                                                accept="application/pdf">
                                            <input type="hidden" name="pdf" value="1">
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-12 col-xs-12">
                                        <div class="form-group">
                                            <label for="input1" class="form-label">Details</label>
                                            <input type="text" class="form-control" name="details" id="details_input"
                                                value="{{ $data->details }}">
                                            <input type="hidden" name="pdf" value="0">
                                        </div>
                                    </div>
                                @endif
                                <!-- Details Text Input -->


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
