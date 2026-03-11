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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> List of Teachers</h1>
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
                                <a href="course.html"
                                    class="breadcrumb__link text-neutral-500 hover-text-main-600 fw-medium"> </a>
                            </li>
                            <li class="breadcrumb__item d-none">
                                <i class="text-neutral-500 d-flex ph-bold ph-caret-right"></i>
                            </li>
                            <li class="breadcrumb__item">
                                <span class="text-main-two-600">Teachers </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->

    <!-- ================================ Instructor Section Start ==================================== -->
    <section class="instructor py-120 position-relative z-1">
        <img src="assets/images/shapes/shape2.png" alt="" class="shape one animation-scalation">
        <img src="assets/images/shapes/shape6.png" alt="" class="shape six animation-scalation">

        <div class="container">
            <div class="section-heading text-center">
                <h2 class="mb-24">Teachers</h2>
            </div>
            <div class="row gy-4">
                @foreach ($staff as $staffs)
                    <div class="col-lg-4 col-sm-6">
                        <div
                            class="instructor-item scale-hover-item bg-white rounded-16 p-12 h-100 border border-neutral-30">
                            <div class="rounded-12 overflow-hidden position-relative bg-dark-yellow">
                                <a href="#" class="w-100 h-100 d-flex align-items-end">
                                    <img src="{{ asset('Upload/' . $staffs->file) }}" style="height: 450px; width: 100%;"
                                        alt="Course Image" class="scale-hover-item__img rounded-12 cover-img transition-2">
                                </a>
                            </div>
                            <div class="p-24 position-relative">
                                <div class="">
                                    <h5 class="mb-28 pb-24 border-bottom border-neutral-50 mb-24 border-dashed border-0">
                                        {{ $staffs->title }}
                                    </h5>
                                    <div class="flex-between gap-8 flex-wrap mb-16">
                                        <div class="flex-align gap-8">
                                            <span class="text-neutral-700 text-lg fw-medium">{{ $staffs->education }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- ================================ Instructor Section End ==================================== -->

@endsection
