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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> {{ $data->title }}</h1>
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
                                <span class="text-main-two-600"> {{ $data->title }} </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->

    <!-- ================================ Blog Details Section Start =================================== -->
    <div class="blog-page-section py-120">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-8">
                    <div class="bg-main-25 rounded-16 p-12 border border-neutral-30">
                        <div class="rounded-12 overflow-hidden position-relative">
                            <img src="{{ asset('Upload/' . $data->image) }}" style="height: 600px; object-fit:cover"
                                alt="Image" class="rounded-12 cover-img transition-2">
                            {{-- <div
                                class="position-absolute inset-inline-end-0 inset-block-end-0 me-16 mb-16 py-12 px-24 rounded-8 bg-main-two-600 text-white fw-medium">
                                
                                Achievements
                            </div> --}}
                        </div>
                        <div class="pt-32 pb-24 px-16 position-relative">
                            <h2 class="mb-24"> {{ $data->title }} </h2>
                            <h5>Class: {{ $data->class }}</h5>
                            <p class="text-neutral-500 mb-32">{{ $data->description }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="border border-neutral-30 rounded-12 bg-main-25 p-32 bg-main-25 mt-24">
                        <h4 class="mb-16">More Related Alumni</h4>
                        <span class="d-block border border-neutral-30 my-24 border-dashed"></span>

                        @foreach ($relatedAlumni as $show)
                            <div class="flex-align gap-16">
                                <a href="{{ route('alumni.details', $show->id) }}" class="flex-shrink-0">
                                    <img src="{{ asset('Upload/' . $show->image) }}" alt="img"
                                        class="w-80 h-80 rounded-8 object-fit-cover">
                                </a>
                                <div class="flex-grow-1">
                                    <h6 class="text-xl mb-10">
                                        <a href="{{ route('alumni.details', $show->id) }}"
                                            class="hover-text-main-600 text-line-2">{{ $show->title }}</a>
                                    </h6>
                                    <span class="text-neutral-500">Class: {{ $show->class }}</span>
                                </div>
                            </div>
                            <span class="d-block border border-neutral-30 my-24 border-dashed"></span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================================ Blog Details Section End =================================== -->

@endsection
