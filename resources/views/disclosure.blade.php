@extends('layouts.header')
@section('content')
    <style>
        .heading {
            text-align: center;
            background-color: red;
            color: #fff;
            font-weight: 700;
            padding: 10px;
            border-radius: 15px 15px 0px 0px;
            margin-bottom: 0;
        }

        .mandatory-disclosure {
            text-align: center;
            background-color: red;
            color: #fff;
            font-weight: 700;
            padding: 10px;
            border-radius: 30px;
            margin-bottom: 0;
        }

        table {
            font-weight: 700;
            padding: 2px;
            border-radius: 0px 0px 15px 15px;
            background-color: #fff;
            box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;
            margin-bottom: 40px;
        }

        .a_class {
            text-align: center;
            background-color: green;
            color: #fff;
            font-weight: 700;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 0;
        }
    </style>
    <!-- ==================== Breadcrumb Start Here ==================== -->
    <section class="breadcrumb py-120 bg-main-25 position-relative z-1 overflow-hidden mb-0">
        <img src="assets/images/shapes/shape1.png" alt="" class="shape one animation-rotation d-md-block d-none">
        <img src="assets/images/shapes/shape2.png" alt="" class="shape two animation-scalation d-md-block d-none">
        <img src="assets/images/shapes/shape3.png" alt="" class="shape eight animation-walking d-md-block d-none">
        <img src="assets/images/shapes/shape5.png" alt="" class="shape six animation-walking d-md-block d-none">
        <img src="assets/images/shapes/shape4.png" alt="" class="shape four animation-scalation">
        <img src="assets/images/shapes/shape4.png" alt="" class="shape nine animation-scalation">

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="breadcrumb__wrapper">
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> Mandatory-Disclosure</h1>
                        <ul class="breadcrumb__list d-flex align-items-center justify-content-center gap-4">
                            <li class="breadcrumb__item">
                                <a href="{{ route('index') }}"
                                    class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium">
                                    <i class="text-lg d-inline-flex ph-bold ph-house"></i> Home</a>
                            </li>
                            <li class="breadcrumb__item">
                                <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                            </li>
                            <li class="breadcrumb__item">
                                <span class="text-main-two-600"> Mandatory-Disclosure </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->
    <div class="course-area bg-img" style="margin-top: 100px">

        <div class="container">

            <div class="team-wrapper col-md-12 col-sm-12 mb-50">
                @foreach ($datas as $data)
                    <div class="info">
                        <h4 class="heading">{{ $data->title }}</h4>

                        {{-- Group: General Information --}}
                        @php
                            $generalContents = $data->contents->where('pdf', 0);
                        @endphp

                        @if ($generalContents->count())
                            {{-- General Info Table --}}
                            <table class="table table-responsive table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Information</th>
                                        <th>Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- loop here --}}
                                    @foreach ($generalContents as $index => $content)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $content->title }}</td>
                                            <td>{{ $content->details }}</td>
                                        </tr>
                                    @endforeach
                                    {{-- end here --}}
                                </tbody>
                            </table>
                        @endif

                        {{-- Group: PDF Documents --}}
                        @php
                            $pdfContents = $data->contents->where('pdf', '!=', 0);
                        @endphp

                        @if ($pdfContents->count())
                            {{-- PDF Info Table --}}
                            <table class="table table-responsive table-hover table-bordered">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>DOCUMENTS/INFORMATION</th>
                                        <th>UPLOADED DOCUMENTS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- loop here --}}
                                    @foreach ($pdfContents as $index => $content)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $content->title }}</td>
                                            <td>
                                                <a class="a_class" target="_blank" href="{{ asset($content->pdf_link) }}">
                                                    Download
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    {{-- end here --}}
                                </tbody>
                            </table>
                        @endif
                    </div>
                @endforeach





            </div>

            {{-- <div class="col-md-12 col-sm-12 mb-50">
                <div class="info">
                    <h4 class="mandatory-disclosure"><a href="{{ asset('Upload/Mandatory_Disclosure_Details_HIS.pdf')}}" target="_blank">Mandatory Disclosure Details </a></h4>
                </div>
            </div> --}}

        </div>
    </div>
@endsection
