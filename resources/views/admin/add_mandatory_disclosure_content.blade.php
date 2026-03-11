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
                        <div class="panel-title">Add Mandatory Disclosure Content</div>
                        <div class="panel-body">
                            <form action="{{ route('admin.mandatory_disclosure_content.create') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-4 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Mandatory Heading</label>
                                        <select class="form-control" name="mandatory_heading_id" required>
                                            <option value="">Select</option>
                                            @foreach ($data as $dataq)
                                                <option value="{{ $dataq->id }}">{{ $dataq->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-8 col-xs-12">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title" required>
                                    </div>
                                </div>

                                <div class="col-md-4 col-xs-12">
                                    <label class="form-label">PDF</label>
                                    <label class="switch">
                                        <input type="checkbox" id="pdf_check" name="pdf">
                                        <span class="slider round"></span>
                                    </label>
                                </div>


                                <!-- PDF Upload Input (initially hidden) -->
                                <div class="col-md-12 col-xs-12" id="pdf_input_container" style="display: none;">
                                    <div class="form-group">
                                        <label for="pdf_file" class="form-label">Upload PDF</label>
                                        <input type="file" class="form-control" name="pdf_link" id="pdf_file"
                                            accept="application/pdf">
                                    </div>
                                </div>

                                <!-- Text Details Input (shown by default) -->
                                <div class="col-md-12 col-xs-12" id="details_input_container">
                                    <div class="form-group">
                                        <label for="input1" class="form-label">Details</label>
                                        <input type="text" class="form-control" name="details" id="details_input"
                                            required>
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
    <script>
        const pdfCheckbox = document.getElementById('pdf_check');
        const pdfInputContainer = document.getElementById('pdf_input_container');
        const detailsInputContainer = document.getElementById('details_input_container');
        const detailsInput = document.getElementById('details_input');
        const pdfFile = document.getElementById('pdf_file');

        pdfCheckbox.addEventListener('change', function() {
            if (this.checked) {
                pdfInputContainer.style.display = 'block';
                detailsInputContainer.style.display = 'none';
                detailsInput.required = false;
                pdfFile.required = true;
            } else {
                pdfInputContainer.style.display = 'none';
                detailsInputContainer.style.display = 'block';
                detailsInput.required = true;
                pdfFile.required = false;
            }
        });
    </script>
@endsection

<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote.min.js"></script>
<script>
    $(document).ready(function() {
        $('.summernote').summernote();
    });
</script>
