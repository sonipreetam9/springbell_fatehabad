@extends('layouts.header')
@section('content')
    <!-- ================================== Banner Three Start =============================== -->
    <section class="banner-three position-relative responsive-arrow overflow-hidden">
        <button type="button" id="banner-three-prev"
            class="slick-arrow-prev slick-arrow flex-center rounded-circle bg-white text-main-600 hover-border-main-600 text-2xl hover-bg-main-600 hover-text-white transition-1 w-56 h-56 position-absolute ms-16 inset-inline-start-0 top-50 translate-middle-y z-3">
            <i class="ph-bold ph-arrow-left"></i>
        </button>
        <button type="button" id="banner-three-next"
            class="slick-arrow-next slick-arrow flex-center rounded-circle bg-white text-main-600 hover-border-main-600 text-2xl hover-bg-main-600 hover-text-white transition-1 w-56 h-56 position-absolute me-16 inset-inline-end-0 top-50 translate-middle-y z-3">
            <i class="ph-bold ph-arrow-right"></i>
        </button>

        <div class="banner-three__slider ">
            <div class="banner-three__item background-img bg-img linear-overlay position-relative"
                data-background-image="{{ asset('assets/images/banner1.png') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-xxl-8 col-xl-12 col-lg-10 z-1">
                            <div class="banner-content pe-md-4">
                                <div class="flex-align gap-8 mb-16 wow bounceInDown">
                                    <span class="text-yellow-600 text-2xl d-flex"><i
                                            class="ph-bold ph-book-open"></i></span>
                                    <h5 class="text-yellow-600 mb-0 fw-medium">MSD Spring Bells Public School</h5>
                                </div>
                                <h1 class="display2 mb-24 text-white fw-medium wow bounceInLeft">
                                    Welcome to <span class="text-yellow-600  wow bounceInRight" data-wow-duration="2s"
                                        data-wow-delay=".5s"> MSD </span> Spring Bells Public School
                                </h1>
                            </div>
                            <div class="buttons-wrapper flex-align flex-wrap gap-24 mt-40">
                                <a href="{{ route('contact') }}"
                                    class="btn btn-main rounded-pill flex-align gap-8  wow bounceInLeft"
                                    data-wow-duration="1s" data-wow-delay=".5s">
                                    Contact Now
                                    <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="banner-three__item background-img bg-img linear-overlay position-relative"
                data-background-image="{{ asset('assets/images/banner2.avif') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-xxl-8 col-xl-12 col-lg-10 z-1">
                            <div class="banner-content pe-md-4">
                                <div class="flex-align gap-8 mb-16 wow bounceInDown">
                                    <span class="text-yellow-600 text-2xl d-flex"><i
                                            class="ph-bold ph-book-open"></i></span>
                                    <h5 class="text-yellow-600 mb-0 fw-medium">MSD Spring Bells Public School</h5>
                                </div>
                                <h1 class="display2 mb-24 text-white fw-medium wow bounceInLeft">
                                    Welcome to <span class="text-yellow-600  wow bounceInRight" data-wow-duration="2s"
                                        data-wow-delay=".5s"> MSD </span> Spring Bells Public School
                                </h1>
                            </div>
                            <div class="buttons-wrapper flex-align flex-wrap gap-24 mt-40">
                                <a href="{{ route('contact') }}"
                                    class="btn btn-main rounded-pill flex-align gap-8  wow bounceInLeft"
                                    data-wow-duration="1s" data-wow-delay=".5s">
                                    Contact Now
                                    <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="banner-three__item background-img bg-img linear-overlay position-relative"
                data-background-image="{{ asset('assets/images/banner1.png') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-xxl-8 col-xl-12 col-lg-10 z-1">
                            <div class="banner-content pe-md-4">
                                <div class="flex-align gap-8 mb-16 wow bounceInDown">
                                    <span class="text-yellow-600 text-2xl d-flex"><i
                                            class="ph-bold ph-book-open"></i></span>
                                    <h5 class="text-yellow-600 mb-0 fw-medium">MSD Spring Bells Public School</h5>
                                </div>
                                <h1 class="display2 mb-24 text-white fw-medium wow bounceInLeft">
                                    Welcome to <span class="text-yellow-600  wow bounceInRight" data-wow-duration="2s"
                                        data-wow-delay=".5s"> MSD </span> Spring Bells Public School
                                </h1>
                            </div>
                            <div class="buttons-wrapper flex-align flex-wrap gap-24 mt-40">
                                <a href="{{ route('contact') }}"
                                    class="btn btn-main rounded-pill flex-align gap-8  wow bounceInLeft"
                                    data-wow-duration="1s" data-wow-delay=".5s">
                                    Contact Now
                                    <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================================== Banner Three End =============================== -->

    <!-- ========================== Info Two Section Start =================================== -->
    <section class="info-two half-bg">
        <div class="container">
            <div class="bg-white box-shadow-md rounded-16 p-16">
                <div class="row gy-4 justify-content-center">
                    <div class="col-xl-4 col-sm-6">
                        <div
                            class="info-two-item flex-align animation-item h-100 gap-28 border border-neutral-30 rounded-12 bg-main-25">
                            <span class="flex-shrink-0">
                                <img src="assets/images/icons/info-two-icon1.png" class="animate__heartBeat" alt="">
                            </span>
                            <div>
                                <h4 class="mb-16">
                                    Qualified Teachers
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6">
                        <div
                            class="info-two-item flex-align animation-item h-100 gap-28 border border-neutral-30 rounded-12 bg-main-two-25">
                            <span class="flex-shrink-0">
                                <img src="assets/images/icons/info-two-icon2.png" class="animate__heartBeat" alt="">
                            </span>
                            <div>
                                <h4 class="mb-16">School Achievement</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-sm-6">
                        <div
                            class="info-two-item flex-align animation-item h-100 gap-28 border border-neutral-30 rounded-12 bg-main-three-25">
                            <span class="flex-shrink-0">
                                <img src="assets/images/icons/info-two-icon3.png" class="animate__heartBeat" alt="">
                            </span>
                            <div>
                                <h4 class="mb-16">Social Awareness</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================== Info Two Section End =================================== -->

    <!-- ================================ About Three Section Start ==================================== -->
    <section class="about-three py-120 position-relative z-1 bg-main-25 overflow-hidden">
        <div class="position-relative">
            <div class="container">
                <div class="row gy-xl-0 gy-5 flex-wrap-reverse align-items-center">
                    <div class="col-xl-6 pe-xl-5">
                        <div class="about-three-thumbs position-relative me-xxl-5">
                            <div class="row gy-4">
                                <div class="col-sm-10">
                                    <img src="{{ asset('Upload/' . $about->file) }}" alt="about-img"
                                        class="about-three-thumbs__one rounded-16 w-100"data-tilt data-tilt-max="8"
                                        data-tilt-speed="500" data-tilt-perspective="5000">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about-three-content">
                            <div class="mb-40">
                                <div class="flex-align d-inline-flex gap-8 mb-16 wow bounceInDown">
                                    <span class="text-main-600 text-2xl d-flex"><i
                                            class="ph-bold ph-book-open"></i></span>
                                    <h5 class="text-main-600 mb-0">About us</h5>
                                </div>
                                <h2 class="mb-24 wow bounceInRight">{{ $about->title }}</h2>
                                <p class="text-neutral-500 wow bounceInUp">{{ $about->short_about }}</p>
                            </div>

                            <div class="pt-40 border-top border-neutral-50 mt-40 border-dashed border-0">
                                <a href="{{ route('about') }}"
                                    class="btn btn-main rounded-pill flex-align d-inline-flex gap-8">
                                    Read More
                                    <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== Choose Us Two Section Start ================================== -->
    <section class="choose-us pt-120 position-relative z-1 mash-bg-main mash-bg-main-two">
        <img src="assets/images/shapes/shape2.png" alt="" class="shape one animation-scalation">
        <img src="assets/images/shapes/shape2.png" alt="" class="shape six animation-scalation">

        <div class="container">
            <div class="row gy-4 align-items-center">

                <!-- Left Content -->
                <div class="col-xl-6">
                    <div class="choose-us__content">

                        <div class="mb-40">
                            <div class="flex-align gap-8 mb-16 wow bounceInDown">
                                <span class="w-8 h-8 bg-main-600 rounded-circle"></span>
                                <h5 class="text-main-600 mb-0">Why Choose Us</h5>
                            </div>

                            <h2 class="mb-24 wow bounceIn">
                                Why Choose MSD Spring Bells Public School?
                            </h2>

                            <p class="text-neutral-500 wow bounceInUp">
                                At MSD Spring Bells Public School, Fatehabad, we are committed to providing quality
                                education
                                in a safe, supportive, and inspiring environment. Our focus is on academic excellence,
                                discipline, and the overall development of every child through modern learning methods and
                                strong moral values.
                            </p>
                        </div>

                        <!-- Points List -->
                        <ul>
                            <li class="flex-align gap-12 mb-16">
                                <span class="flex-shrink-0 text-xl text-main-600 d-flex">
                                    <i class="ph-bold ph-checks"></i>
                                </span>
                                <span class="flex-grow-1 text-neutral-500">
                                    Experienced and Caring Teachers
                                </span>
                            </li>

                            <li class="flex-align gap-12 mb-16">
                                <span class="flex-shrink-0 text-xl text-main-600 d-flex">
                                    <i class="ph-bold ph-checks"></i>
                                </span>
                                <span class="flex-grow-1 text-neutral-500">
                                    Strong Focus on Discipline and Values
                                </span>
                            </li>

                            <li class="flex-align gap-12 mb-16">
                                <span class="flex-shrink-0 text-xl text-main-600 d-flex">
                                    <i class="ph-bold ph-checks"></i>
                                </span>
                                <span class="flex-grow-1 text-neutral-500">
                                    Holistic Development with Sports & Activities
                                </span>
                            </li>

                            <li class="flex-align gap-12 mb-16">
                                <span class="flex-shrink-0 text-xl text-main-600 d-flex">
                                    <i class="ph-bold ph-checks"></i>
                                </span>
                                <span class="flex-grow-1 text-neutral-500">
                                    Safe and Student-Friendly Learning Environment
                                </span>
                            </li>
                        </ul>

                    </div>
                </div>

                <!-- Right Image -->
                <div class="col-xl-6">
                    <div class="choose-us__thumbs position-relative">

                        <div class="text-end" data-aos="zoom-out">
                            <div class="d-sm-inline-block d-block position-relative">

                                <img src="{{ asset('assets/images/why-choose.png') }}"
                                    alt="Why Choose MSD Spring Bells Public School"
                                    class="choose-us__thumbs__one rounded-16 w-100">

                                <span
                                    class="shadow-main-two w-80 h-80 flex-center bg-main-two-600 rounded-circle position-absolute inset-block-start-0 inset-inline-start-0 mt-40 ms--40 animation-upDown">
                                    <img src="assets/images/icons/book.png" alt="Book Icon">
                                </span>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ============================== Choose Us Two Section End ================================== -->


    <section class="instructor py-120 bg-main-25 position-relative z-1">

        <div class="container">
            <div class="max-w-535-px text-center mx-auto mb-60">
                <div class="text-20 fw-semibold text-main-600 d-flex gap-8 mb-16 justify-content-center"
                    data-aos="fade-down">
                    <span>
                        <i class="ph-bold ph-book-open"></i>
                    </span>
                    <span>Rank Students</span>
                </div>
                <h2 class="text-neutral-700 mb-24 wow bounceIn">Top Rank Students</h2>
            </div>


            <div class="our-popular-slider">
                @foreach ($rankstudent as $dataq)
                    <div>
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

    <!-- ===================================== Testimonials Section Three Start ================================= -->
    <section class="testimonials-two py-120 position-relative z-1">
        <div class="container">

            <div class="section-heading text-center">
                <div class="flex-align d-inline-flex gap-8 mb-16 wow bounceInDown">
                    <span class="text-main-600 text-2xl d-flex"><i class="ph-bold ph-book"></i></span>
                    <h5 class="text-main-600 mb-0">Testimonials</h5>
                </div>
                <h2 class="mb-24 wow bounceIn">What Our Students Say</h2>
            </div>

            <div class="testimonials-two-slider">
                @foreach ($reviews as $review)
                    <div class="testimonials-two-item bg-main-25 rounded-12 p-32">
                        <ul class="flex-align gap-8 mb-16">
                            <li class="text-warning-600 text-xl d-flex"><i class="ph-fill ph-star"></i></li>
                            <li class="text-warning-600 text-xl d-flex"><i class="ph-fill ph-star"></i></li>
                            <li class="text-warning-600 text-xl d-flex"><i class="ph-fill ph-star"></i></li>
                            <li class="text-warning-600 text-xl d-flex"><i class="ph-fill ph-star"></i></li>
                            <li class="text-warning-600 text-xl d-flex"><i class="ph-fill ph-star-half"></i></li>
                        </ul>
                        <p class="text-neutral-700 text-xl">{{ $review->review }}</p>
                        <div
                            class="flex-between gap-24 flex-wrap pt-28 mt-28 border-top border-neutral-50 mt-28 border-dashed border-0">
                            <div class="flex-align gap-24 ">

                                <div class="">
                                    <h5 class="mb-8 fw-medium">{{ $review->name }}</h5>
                                </div>
                            </div>
                            <span class="quate text-48 d-flex opacity-25">
                                <img src="assets/images/icons/quote-icon.png" alt="">
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex-center gap-16 mt-40">
                <button type="button" id="testimonials-two-prev"
                    class="slick-prev slick-arrow flex-center rounded-circle border border-gray-100 hover-border-main-600 text-xl hover-bg-main-600 hover-text-white transition-1 w-48 h-48">
                    <i class="ph ph-caret-left"></i>
                </button>
                <button type="button" id="testimonials-two-next"
                    class="slick-next slick-arrow flex-center rounded-circle border border-gray-100 hover-border-main-600 text-xl hover-bg-main-600 hover-text-white transition-1 w-48 h-48">
                    <i class="ph ph-caret-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- =========================== Blog Two SEction Start ============================= -->
    <section class="blog-two py-120 bg-main-25">
        <div class="container">
            <div class="section-heading text-center">
                <div class="flex-align d-inline-flex gap-8 mb-16 wow bounceInDown">
                    <span class="text-main-600 text-2xl d-flex"><i class="ph-bold ph-book-open"></i></span>
                    <h5 class="text-main-600 mb-0">Latest News</h5>
                </div>
                <h2 class="mb-24 wow bounceIn">Latest News</h2>
            </div>
            <div class="blog-two-slider">
                @foreach ($news as $data)
                    <div class="scale-hover-item bg-white rounded-16 p-12 h-100">
                        <div class="course-item__thumb rounded-12 overflow-hidden position-relative">
                            <a href="{{ route('news-detail', $data->id) }}" class="w-100 h-100">
                                <img src="{{ asset('Upload/' . $data->file) }}" alt="Course Image" style="width: 100%; height: 350px;"
                                    class="scale-hover-item__img rounded-12 cover-img transition-2">
                            </a>
                            <div
                                class="position-absolute inset-inline-end-0 inset-block-end-0 me-16 mb-16 py-12 px-24 rounded-8 bg-main-three-600 text-white fw-medium">
                                <h3 class="mb-0 text-white fw-medium">{{ $data->created_at->format('d') }}</h3>
                                {{ $data->created_at->format('M') }}
                            </div>
                        </div>
                        <div class="pt-32 pb-24 px-16 position-relative">
                            <h5 class="mb-28">
                                <a href="{{ route('news-detail', $data->id) }}"
                                    class="link text-line-2">{{ $data->title }}</a>
                            </h5>
                            <div
                                class="flex-between gap-8 pt-24 border-top border-neutral-50 mt-28 border-dashed border-0">
                                <a href="{{ route('news-detail', $data->id) }}"
                                    class="flex-align gap-8 text-main-600 hover-text-decoration-underline transition-1 fw-semibold"
                                    tabindex="0">
                                    Read More
                                    <i class="ph ph-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="flex-align gap-16 mt-40 justify-content-center">
                <button type="button" id="blog-two-prev"
                    class="slick-prev slick-arrow flex-center rounded-circle border border-gray-100 hover-border-main-600 text-xl hover-bg-main-600 hover-text-white transition-1 w-48 h-48"
                    style="">
                    <i class="ph ph-caret-left"></i>
                </button>
                <button type="button" id="blog-two-next"
                    class="slick-next slick-arrow flex-center rounded-circle border border-gray-100 hover-border-main-600 text-xl hover-bg-main-600 hover-text-white transition-1 w-48 h-48"
                    style="">
                    <i class="ph ph-caret-right"></i>
                </button>
            </div>
        </div>
    </section>
    <!-- =========================== Blog Two SEction End ============================= -->
@endsection
