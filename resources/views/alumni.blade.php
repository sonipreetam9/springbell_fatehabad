@extends('layouts.header')
@section('content')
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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> Alumni Students</h1>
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
                                <span class="text-main-two-600"> Our Alumni Student</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->


    <section class="faculty pb-120 pt-120">
        <div class="container">
            <div class="row gy-4">
                @foreach ($data as $dataq)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="400">
                        <div class="scale-hover-item bg-white rounded-16 p-12 h-100 box-shadow-md">
                            <div class="course-item__thumb rounded-12 overflow-hidden position-relative">
                                <a href="{{ route('alumni.details', $dataq->id) }}" class="w-100 h-100">
                                    <img src="{{ asset('Upload/' . $dataq->image) }}" alt="Image"
                                        class="scale-hover-item__img rounded-12 cover-img transition-2">
                                </a>
                            </div>
                            <div class="pt-32 pb-24 px-16 position-relative">
                                <div class="">
                                    {{-- <span class="text-up py-12 px-24 rounded-8 bg-main-two-600 text-white fw-medium">Achievements</span> --}}
                                    <h5 class="mb-28">
                                        <a href="{{ route('alumni.details', $dataq->id) }}"
                                            class="link text-line-2">{{ $dataq->title }}</a>
                                    </h5>
                                    <ul class="check-list">
                                        <li class="flex-align gap-8">
                                            <span class="text-neutral-500 text-md">Class: {{ $dataq->class }}</span>
                                        </li>

                                    </ul>
                                </div>
                                <div
                                    class="flex-between gap-8 pt-24 border-top border-neutral-50 mt-28 border-dashed border-0">
                                    <a href="{{ route('alumni.details', $dataq->id) }}"
                                        class="flex-align gap-8 text-main-600 hover-text-decoration-underline transition-1 fw-semibold"
                                        tabindex="0">
                                        Show details
                                        <i class="ph ph-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- ================================ Blog Page Section End =================================== -->
@endsection
