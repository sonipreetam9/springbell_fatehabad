@extends('layouts.header')
@section('content')
    <style>
        .custom-popup {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #28a745, #218838);
            /* Default green gradient */
            color: #fff;
            padding: 16px 24px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            opacity: 0;
            animation: fadeSlideIn 0.5s ease-out forwards;
            max-width: 90%;
            text-align: right;
            box-sizing: border-box;
        }

        .bg-danger {
            background: linear-gradient(135deg, #dc3545, #bd2130);
        }

        .bg-success {
            background: linear-gradient(135deg, #28a745, #218838);
        }

        @keyframes fadeSlideIn {
            0% {
                top: 0;
                opacity: 0;
            }

            100% {
                top: 20px;
                opacity: 1;
            }
        }

        @media (max-width: 576px) {
            .custom-popup {
                padding: 12px 16px;
                font-size: 14px;
            }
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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> Contact us</h1>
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
                                <span class="text-main-two-600"> Contact us</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->

    <!-- =============================== Contact Section Start ================================== -->
    <section class="contact py-120">
        <div class="container">
            <div class="section-heading text-center">
                <div class="flex-align d-inline-flex gap-8 mb-16">
                    <span class="text-main-600 text-2xl d-flex"><i class="ph-bold ph-book"></i></span>
                    <h5 class="text-main-600 mb-0">Get In Touch</h5>
                </div>
                <h2 class="mb-24">Let us help you</h2>
            </div>
            <div class="row gy-4">
                <div class="col-xl-4 col-md-6">
                    <div
                        class="contact-item bg-main-25 border border-neutral-30 rounded-12 px-32 py-40 d-flex align-items-start gap-24 hover-bg-main-600 transition-2 hover-border-main-600">
                        <span
                            class="contact-item__icon w-60 h-60 text-32 flex-center rounded-circle bg-main-600 text-white flex-shrink-0">
                            <i class="ph ph-map-pin-line"></i>
                        </span>
                        <div class="flex-grow-1">
                            <h4 class="mb-12">Main Office</h4>
                            <p class="text-neutral-500">{{ $comp_address }}</p>
                            <a href="javascript:void(0)"
                                class="text-main-600 fw-semibold text-decoration-underline mt-16">Find Location</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div
                        class="contact-item bg-main-25 border border-neutral-30 rounded-12 px-32 py-40 d-flex align-items-start gap-24 hover-bg-main-600 transition-2 hover-border-main-600">
                        <span
                            class="contact-item__icon w-60 h-60 text-32 flex-center rounded-circle bg-main-600 text-white flex-shrink-0">
                            <i class="ph ph-envelope-open"></i>
                        </span>
                        <div class="flex-grow-1">
                            <h4 class="mb-12">Email Address</h4>
                            <p class="text-neutral-500">{{ $comp_email }}</p>
                            <a href="mailto:{{ $comp_email }}"
                                class="text-main-600 fw-semibold text-decoration-underline mt-16">Get In Touch</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div
                        class="contact-item bg-main-25 border border-neutral-30 rounded-12 px-32 py-40 d-flex align-items-start gap-24 hover-bg-main-600 transition-2 hover-border-main-600">
                        <span
                            class="contact-item__icon w-60 h-60 text-32 flex-center rounded-circle bg-main-600 text-white flex-shrink-0">
                            <i class="ph ph-phone-call"></i>
                        </span>
                        <div class="flex-grow-1">
                            <h4 class="mb-12">Phone Number</h4>
                            <p class="text-neutral-500">+91 {{ $comp_phone1 }}</p>
                            <p class="text-neutral-500">+91 {{ $comp_phone2 }}</p>
                            <a href="tel:{{ $comp_phone1 }}"
                                class="text-main-600 fw-semibold text-decoration-underline mt-16">Contact Us Today!</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =============================== Contact Section End ================================== -->



    <!-- ====================== Contact Form Section Start ========================= -->
    <section class="contact-form-section py-240 bg-main-25 position-relative z-1">
        <img src="assets/images/bg/wave-bg.png" alt=""
            class="position-absolute top-0 start-0 w-100 h-100 z-n1 d-lg-block d-none">
        <div class="container">
            <div class="row gy-5 align-items-center">
                <div class="col-xl-7 col-lg-6 pe-lg-5">
                    <div class="mb-40 md-xl-5">
                        <div class="flex-align d-inline-flex gap-8 mb-16">
                            <span class="text-main-600 text-2xl d-flex"><i class="ph-bold ph-book"></i></span>
                            <h5 class="text-main-600 mb-0">Contact Us</h5>
                        </div>
                        <h2 class="mb-24">Have questions? don't hesitate to contact us</h2>
                        <p class="text-neutral-500 text-line-3 max-w-636">We are passionate about transforming lives through
                            education. Founded with a vision to make learning accessible to all, we believe in the power of
                            knowledge to unlock opportunities and shape the future.</p>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6">
                    <div class="p-24 bg-white rounded-12 box-shadow-md">
                        <div class="border border-neutral-30 rounded-8 bg-main-25 p-24">
                            <form method="POST" action="{{ route('contact.form') }}">
                                @csrf
                                @if (session('error'))
                                    <div class="alert alert-danger custom-popup" id="popupMessage">{{ session('error') }}
                                    </div>
                                @endif
                                @if (session('message'))
                                    <div class="alert alert-success custom-popup" id="popupMessage">
                                        {{ session('message') }}</div>
                                @endif
                                <h4 class="mb-0">Get In Touch</h4>
                                <span class="d-block border border-neutral-30 my-24 border-dashed"></span>
                                <div class="mb-24">
                                    {{-- <label for="name" class="text-neutral-700 text-lg fw-medium mb-12">Name </label> --}}
                                    <input type="text" name="name"
                                        class="common-input rounded-pill border-transparent focus-border-main-600"
                                        id="name" placeholder="Enter Name..." required>
                                </div>
                                <div class="mb-24">
                                    {{-- <label for="email" class="text-neutral-700 text-lg fw-medium mb-12">Email </label> --}}
                                    <input type="email" name="email"
                                        class="common-input rounded-pill border-transparent focus-border-main-600"
                                        id="email" placeholder="Enter Email..." required>
                                </div>
                                <div class="mb-24">
                                    {{-- <label for="phone" class="text-neutral-700 text-lg fw-medium mb-12">Phone </label> --}}
                                    <input type="text" name="phone" maxlength="10"
                                        class="common-input rounded-pill border-transparent focus-border-main-600"
                                        id="phone" placeholder="Enter Your Number..." required>
                                </div>
                                <div class="mb-24">
                                    {{-- <label for="desc" class="text-neutral-700 text-lg fw-medium mb-12">Message</label> --}}
                                    <textarea id="text" name="message"
                                        class="common-input rounded-24 border-transparent focus-border-main-600 h-110"
                                        placeholder="Enter Your Message..."></textarea>
                                </div>
                                <div class="mb-0">
                                    <button type="submit" class="btn btn-main rounded-pill flex-center gap-8 mt-40">
                                        Send Message
                                        <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====================== Contact Form Section End ========================= -->


    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3473.1740566931726!2d75.4533562!3d29.4821195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391164312ad11fd3%3A0x24ef0d039df61cc0!2sM.S.D.%20Springbells%20Public%20School!5e0!3m2!1sen!2sin!4v1770624274877!5m2!1sen!2sin"
        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>

    <!-- ================================= Certificate Section Start ================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const popup = document.getElementById('popupMessage');
            if (popup) {
                setTimeout(() => {
                    popup.style.transition = 'opacity 0.5s ease';
                    popup.style.opacity = '0';
                    setTimeout(() => popup.style.display = 'none', 500);
                }, 5000);
            }
        });
    </script>
    <!-- ================================= Certificate Section End ================================= -->
@endsection
