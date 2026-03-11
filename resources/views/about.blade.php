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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> About Us</h1>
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
                                <span class="text-main-two-600"> About Us </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->

    <!-- ================================ About Section Start ==================================== -->
    <section class="about-three py-120 position-relative z-1 overflow-hidden">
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
                                    <span class="text-main-600 text-2xl d-flex"><i class="ph-bold ph-book-open"></i></span>
                                    <h5 class="text-main-600 mb-0">About us</h5>
                                </div>
                                <h2 class="mb-24 wow bounceInRight">{{ $about->title }}</h2>
                                <p class="text-neutral-500  wow bounceInUp">{{ $about->long_about }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================================ About Section End ==================================== -->

    <section class="choose-us pt-120 position-relative z-1 bg-main-25 mash-bg-main mash-bg-main-two">
        <img src="assets/images/shapes/shape2.png" alt="" class="shape one animation-scalation">
        <img src="assets/images/shapes/shape2.png" alt="" class="shape six animation-scalation">

        <div class="container">
            <div class="row gy-4">
                <div class="col-xl-12">
                    <div class="choose-us__content">
                        <div class="mb-40">
                            <div class="flex-align gap-8 mb-16 wow bounceInDown">
                                <span class="w-8 h-8 bg-main-600 rounded-circle"></span>
                                <h5 class="text-main-600 mb-0">Vision & Mission</h5>
                            </div>

                            <h2 class="mb-24 wow bounceIn">Our Vision</h2>
                            <p class="text-neutral-500 wow bounceInUp">
                                At MSD Spring Bells Public School, our vision is to provide a nurturing and inspiring
                                learning environment
                                where every child grows with confidence, knowledge, and strong values. We aim to shape
                                students into
                                responsible citizens, creative thinkers, and future leaders who contribute positively to
                                society.
                            </p>
                        </div>

                        <div class="mb-40">
                            <h2 class="mb-24 wow bounceIn">Our Mission</h2>
                            <p class="text-neutral-500 wow bounceInUp">
                                Our mission is to deliver quality education that promotes academic excellence, discipline,
                                and overall
                                personality development. We are committed to creating a safe, supportive, and inclusive
                                atmosphere where
                                students are encouraged to explore their talents, build moral character, and achieve their
                                full potential
                                through modern teaching and holistic growth.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
    </section>


    <!-- ========================== Counter Section start ============================== -->
    <section class="counter py-120">
        <div class="container">
            <div class="row gy-4">
                <div class="col-xl-4 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="200">
                    <div
                        class="counter-item animation-item h-100 text-center px-16 py-32 rounded-12 bg-main-25 border border-neutral-30">
                        <span
                            class="w-80 h-80 flex-center d-inline-flex bg-white text-main-600 text-40 rounded-circle box-shadow-md mb-24">
                            <i class="animate__wobble ph ph-users"></i>
                        </span>
                        <h2 class="display-four mb-16 text-neutral-700 counter">50+</h2>
                        <span class="text-neutral-500 text-lg">Teachers</span>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="600">
                    <div
                        class="counter-item animation-item h-100 text-center px-16 py-32 rounded-12 bg-main-25 border border-neutral-30">
                        <span
                            class="w-80 h-80 flex-center d-inline-flex bg-white text-main-600 text-40 rounded-circle box-shadow-md mb-24">
                            <i class="animate__wobble ph ph-thumbs-up"></i>
                        </span>
                        <h2 class="display-four mb-16 text-neutral-700 counter">100%</h2>
                        <span class="text-neutral-500 text-lg">Satisfaction Rate</span>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-6 col-xs-6" data-aos="fade-up" data-aos-duration="800">
                    <div
                        class="counter-item animation-item h-100 text-center px-16 py-32 rounded-12 bg-main-two-25 border border-neutral-30">
                        <span
                            class="w-80 h-80 flex-center d-inline-flex bg-white text-main-two-600 text-40 rounded-circle box-shadow-md mb-24">
                            <i class="animate__wobble ph ph-users-three"></i>
                        </span>
                        <h2 class="display-four mb-16 text-neutral-700 counter">10k+</h2>
                        <span class="text-neutral-500 text-lg">Students Community</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========================== Counter Section End ============================== -->
@endsection
