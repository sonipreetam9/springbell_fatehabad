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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> Top Rank Student</h1>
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
                                <span class="text-main-two-600"> Top Rank Student </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->

    <section class="instructor py-120 position-relative z-1">
        <div class="container">
            {{-- <div class="max-w-535-px text-center mx-auto mb-60">
                <div class="text-20 fw-semibold text-main-600 d-flex gap-8 mb-16 justify-content-center"
                    data-aos="fade-down">
                    <span>
                        <i class="ph-bold ph-book-open"></i>
                    </span>
                    <span>Rank Students</span>
                </div>
                <h2 class="text-neutral-700 mb-24 wow bounceIn">Top Rank Students</h2>
            </div> --}}

            <div class="our-popular-slider">
                @foreach ($students as $dataq)
                    <div data-aos="fade-up" data-aos-duration="600">
                        <div
                            class="instructor-item scale-hover-item bg-white rounded-16 transition-03 p-12 h-100 border border-neutral-30 hover-border-main-600 border">
                            <div class="rounded-12 overflow-hidden position-relative bg-dark-yellow">
                                <img src="{{ asset('Upload/' . $dataq->image) }}" alt="Image" style="width: 100%; height: 150px; object-fit: cover;"
                                    class="scale-hover-item__img rounded-12 cover-img transition-2">
                            </div>
                            <div class="p-24">
                                <div class="text-center">
                                    <h5 class="mb-4">
                                        <div class="link text-line-2">{{ $dataq->title }}</div>
                                    </h5>
                                    <span>Class: {{ $dataq->class }}</span><br>
                                    <span>Percentage: {{ $dataq->percentage }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex-align gap-16 mt-40 justify-content-center">
                <button type="button" id="our-popular-prev"
                    class="slick-prev slick-arrow flex-center rounded-circle border border-gray-100 hover-border-main-600 text-xl hover-bg-main-600 hover-text-white transition-1 w-48 h-48"
                    data-aos="fade-right">
                    <i class="ph ph-caret-left"></i>
                </button>
                <button type="button" id="our-popular-next"
                    class="slick-next slick-arrow flex-center rounded-circle border border-gray-100 hover-border-main-600 text-xl hover-bg-main-600 hover-text-white transition-1 w-48 h-48"
                    data-aos="fade-left">
                    <i class="ph ph-caret-right"></i>
                </button>
            </div>

        </div>
    </section>
@endsection
