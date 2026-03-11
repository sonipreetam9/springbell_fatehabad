<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $comp_name }}</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/logo/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plyr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/editor-quill.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/dataTables.dataTables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">

</head>

<body>

    <!--==================== Preloader Start ====================-->
    {{-- <div class="preloader">
        <img src="assets/images/icons/preloader.gif" alt="">
    </div> --}}
    <!--==================== Preloader End ====================-->

    <div class="overlay"></div>
    <div class="side-overlay"></div>

    <!-- ==================== Scroll to Top End Here ==================== -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <!-- ==================== Mobile Menu Start Here ==================== -->
    <div class="mobile-menu scroll-sm d-lg-none d-block">
        <button type="button" class="close-button"><i class="ph ph-x"></i> </button>
        <div class="mobile-menu__inner">
            <a href="{{ route('index') }}" class="mobile-menu__logo">
                <img src="{{ asset('assets/images/logo/logo.png') }}" style="border-radius: 10px" alt="Logo">
            </a>
            <div class="mobile-menu__menu">
                <ul class="nav-menu flex-align nav-menu--mobile">
                    <li class="nav-menu__item activePage">
                        <a href="{{ route('index') }}" class="nav-menu__link">Home</a>
                    </li>
                    <li class="nav-menu__item">
                        <a href="{{ route('about') }}" class="nav-menu__link">About us</a>
                    </li>
                    <li class="nav-menu__item">
                        <a href="{{ route('course') }}" class="nav-menu__link">Classes</a>
                    </li>
                    <li class="nav-menu__item">
                        <a href="{{ route('staff') }}" class="nav-menu__link">Teacher</a>
                    </li>
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">Gallery</a>
                        <ul class="nav-submenu scroll-sm">
                            <li class="nav-submenu__item">
                                <a href="{{ route('gallery') }}" class="nav-submenu__link hover-bg-neutral-30"> Gallery
                                    Images</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="{{ route('blog') }}" class="nav-submenu__link hover-bg-neutral-30">Blog </a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="{{ route('event') }}" class="nav-submenu__link hover-bg-neutral-30">Event</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="{{ route('news') }}" class="nav-submenu__link hover-bg-neutral-30">News</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-menu__item">
                        <a href="{{ route('disclosure') }}" class="nav-menu__link">
                            Mandatory Disclosure
                        </a>
                    </li>
                    {{-- <li class="nav-menu__item">
                        <a href="{{ route('principal') }}" class="nav-menu__link">Principal's Message</a>
                    </li> --}}
                    <li class="nav-menu__item has-submenu">
                        <a href="javascript:void(0)" class="nav-menu__link">Achievement</a>
                        <ul class="nav-submenu scroll-sm">
                            <li class="nav-submenu__item">
                                <a href="{{ route('gallery') }}" class="nav-submenu__link hover-bg-neutral-30">Top Rank
                                    Student</a>
                            </li>
                            <li class="nav-submenu__item">
                                <a href="{{ route('alumni.student') }}"
                                    class="nav-submenu__link hover-bg-neutral-30">Alumni Student </a>
                            </li>

                        </ul>
                    </li>
                    <li class="nav-menu__item">
                        <a href="{{ route('contact') }}" class="nav-menu__link">Contact us</a>
                    </li>

                </ul>
            </div>
            <div class="row mt-20">
                <div class="col-4">
                    <a href="#">
                        <img src="{{ asset('assets/images/facebook.png') }}" alt="facebook" class="img-fluid"
                            style="margin-left: 10px">
                        <p style="font-size: 12px;">Facebook</p>
                    </a>
                </div>
                <div class="col-4">
                    <a href="#">
                        <img src="{{ asset('assets/images/instagram.png') }}" alt="instagram" class="img-fluid"
                            style="margin-left: 10px">
                        <p style="font-size: 12px;">Instagram</p>
                    </a>
                </div>
                <div class="col-4">
                    <a href="#">
                        <img src="{{ asset('assets/images/youtube.png') }}" alt="youtube" class="img-fluid"
                            style="margin-left: 10px">
                        <p style="font-size: 12px;">Youtube</p>
                    </a>
                </div>
            </div>

        </div>
    </div>
    <!-- ==================== Mobile Menu End Here ==================== -->

    <!-- ==================== Header Start Here ==================== -->
    <header class="header">
        <div class="container container--xl">
            <nav class="header-inner flex-between gap-8">

                <div class="header-content-wrapper flex-align flex-grow-1">
                    <!-- Logo Start -->
                    <div class="logo">
                        <a href="{{ route('index') }}" class="link">
                            <img src="{{ asset('assets/images/logo/logo.png') }}"
                                style="height: 80px; border-radius: 10px" alt="Logo">
                        </a>
                    </div>

                    <div class="header-menu d-lg-block d-none">
                        <ul class="nav-menu flex-align ">
                            <li class="nav-menu__item">
                                <a href="{{ route('index') }}" class="nav-menu__link">Home</a>
                            </li>
                            <li class="nav-menu__item">
                                <a href="{{ route('about') }}" class="nav-menu__link">About us</a>
                            </li>
                            <li class="nav-menu__item">
                                <a href="{{ route('course') }}" class="nav-menu__link">Classes</a>
                            </li>
                            <li class="nav-menu__item">
                                <a href="{{ route('staff') }}" class="nav-menu__link">Teacher</a>
                            </li>

                            <li class="nav-menu__item has-submenu">
                                <a href="javascript:void(0)" class="nav-menu__link">Gallery</a>
                                <ul class="nav-submenu scroll-sm">
                                    <li class="nav-submenu__item">
                                        <a href="{{ route('gallery') }}"
                                            class="nav-submenu__link hover-bg-neutral-30">
                                            Gallery Image</a>
                                    </li>
                                    <li class="nav-submenu__item">
                                        <a href="{{ route('blog') }}" class="nav-submenu__link hover-bg-neutral-30">
                                            Blog</a>
                                    </li>
                                    <li class="nav-submenu__item">
                                        <a href="{{ route('event') }}"
                                            class="nav-submenu__link hover-bg-neutral-30">Events</a>
                                    </li>
                                    <li class="nav-submenu__item">
                                        <a href="{{ route('news') }}"
                                            class="nav-submenu__link hover-bg-neutral-30">News</a>
                                    </li>
                                    
                                </ul>
                            </li>
                            <li class="nav-menu__item">
                                <a href="{{ route('disclosure') }}" class="nav-menu__link">Mandatory Disclosure</a>
                            </li>
                            <li class="nav-menu__item has-submenu">
                                <a href="javascript:void(0)" class="nav-menu__link">Achievement</a>
                                <ul class="nav-submenu scroll-sm">
                                    <li class="nav-submenu__item">
                                        <a href="{{ route('rank.student') }}"
                                            class="nav-submenu__link hover-bg-neutral-30">Top Rank Students</a>
                                    </li>
                                    <li class="nav-submenu__item">
                                        <a href="{{ route('alumni.student') }}"
                                            class="nav-submenu__link hover-bg-neutral-30">Alumni Students</a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-menu__item">
                                <a href="{{ route('contact') }}" class="nav-menu__link">Contact us</a>
                            </li>
                        </ul>
                    </div>
                    <!-- Menu End  -->
                </div>

                <!-- Header Right start -->
                <div class="header-right flex-align">
                    {{-- <form action="#" class="search-form position-relative d-xl-block d-none">
                        <input type="text" class="common-input rounded-pill bg-main-25 pe-48 border-neutral-30"
                            placeholder="Search...">
                        <button type="submit"
                            class="w-36 h-36 bg-main-600 hover-bg-main-700 rounded-circle flex-center text-md text-white position-absolute top-50 translate-middle-y inset-inline-end-0 me-8">
                            <i class="ph-bold ph-magnifying-glass"></i>
                        </button>
                    </form> --}}

                    <button type="button" class="toggle-mobileMenu d-lg-none text-neutral-200 flex-center">
                        <i class="ph ph-list"></i>
                    </button>
                </div>
                <!-- Header Right End  -->
            </nav>
        </div>
    </header>

    @yield('content')
    @include('layouts.footer')
