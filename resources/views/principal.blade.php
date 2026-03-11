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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> Messages from the Principal & the
                            President</h1>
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
                                <span class="text-main-two-600"> Principal & President </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->

    <!-- ================================ Instructor Details Section Start ==================================== -->

    <section class="instructor-details position-relative z-1 mt-50">
        <div class="container">
            <div class="row gy-4 pb-20">
                <div class="col-lg-4">
                    <div class="instructor-details__thumb">
                        <img src="{{ asset('assets/images/principal.jpg') }}" alt=""
                            class="max-h-416 max-w-416 cover-img" style="border-radius: 10px">
                        <br>

                        <h4 class="text-center mt-20">Principal: Mr. Deepak Singh Rana</h4>

                        <h6 class="text-center">Harvard International School, Bhatoli</h6>
                    </div>
                </div>
                <div class="col-lg-8 ps-xl-5">
                    <div class="ps-lg-5">
                        <h5 class="text-main-600 mb-0">Message from the Principal
                        </h5>
                        <h2 class="my-16">Dear Parents
                        </h2>
                        <span class="text-neutral-700">Greetings from Harvard International School, Bhatoli!
                        </span>
                        <span class="text-neutral-700 mt-10">It gives me immense pride and joy to welcome you to our school
                            family. Since our humble beginning in April 2017, Harvard International School has stood strong
                            with a clear mission—to provide quality education that nurtures every child’s potential.
                        </span>
                        <span class="text-neutral-700 mt-10">As the Principal, I feel privileged to lead a team of
                            dedicated, compassionate, and qualified teachers who work tirelessly to shape young minds with
                            knowledge, values, and life skills. At Harvard, we don’t just teach—we care, guide, and inspire.
                            Every child is looked after individually, ensuring no one is left behind, and every talent is
                            encouraged.
                        </span>
                        <span class="text-neutral-700 mt-10">We are proud to say that Harvard International School has
                            emerged as the most trusted name in education in our region. While others may compete, we
                            continue to lead—thanks to the unwavering trust of parents like you and the sincere efforts of
                            our teaching staff.
                        </span>
                        <span class="text-neutral-700 mt-10">To all the parents who have shown faith in us—thank you. Your
                            belief in our vision motivates us every day. Together, let us continue to shape the future of
                            our children and make them confident, responsible, and successful individuals.

                        </span>
                        <span class="text-neutral-700 mt-10">Warm regards,
                        </span><br>
                        <span class="text-neutral-700">Mr. Deepak Singh Rana
                        </span><br>
                        <span class="text-neutral-700">Principal,
                        </span><br>
                        <span class="text-neutral-700">Harvard International School, Bhatoli
                        </span><br>
                        <span class="text-neutral-700">PO Mand Pandher, Tehsil Dasuya, Distt. Hoshiarpur, Punjab
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="instructor-details py-120 position-relative z-1">
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4">
                    <div class="instructor-details__thumb">
                        <img src="{{ asset('assets/images/president.jpg') }}" alt=""
                            class="max-h-416 max-w-416 cover-img" style="border-radius: 10px">
                        <br>

                        <h4 class="text-center mt-20">President: Mrs. Kanchan Sharma</h4>

                        <h6 class="text-center">Harvard International School, Bhatoli</h6>
                    </div>
                </div>
                <div class="col-lg-8 ps-xl-5">
                    <div class="ps-lg-5">
                        <h5 class="text-main-600 mb-0">Message from the President
                        </h5>
                        <h2 class="my-16">Dear Parents and Well-Wishers
                        </h2>
                        <span class="text-neutral-700">It is with great pride and heartfelt gratitude that I welcome you to
                            Harvard International School, Bhatoli.
                        </span>
                        <span class="text-neutral-700 mt-10">Since the inception of our school in April 2017, our mission
                            has been
                            crystal clear: to provide a safe, value-based, and academically strong environment where every
                            child can flourish. Today, as I look at our growing family of students, staff, and supportive
                            parents, I feel deeply thankful for the trust you have placed in us.
                        </span>
                        <span class="text-neutral-700 mt-10">At Harvard International School, we believe that education is
                            not
                            just about books—it’s about building character, nurturing creativity, and empowering students
                            with confidence to face the future. Under the able leadership of Mr. Deepak Singh Rana, our
                            Principal, and his team of dedicated educators, we continue to stand out as a symbol of
                            excellence in education in our region.
                        </span>
                        <span class="text-neutral-700 mt-10">I assure every parent that your child is in caring, capable
                            hands. We
                            are committed to not only imparting knowledge but also instilling the values of respect,
                            discipline, and integrity in our students.
                        </span>
                        <span class="text-neutral-700 mt-10">Thank you for being part of our journey. Let us continue
                            working
                            together to give our children the best future possible.
                        </span>
                        <span class="text-neutral-700 mt-10">Warm regards,
                        </span><br>
                        <span class="text-neutral-700">Mrs. Kanchan Sharma
                        </span><br>
                        <span class="text-neutral-700">President,
                        </span><br>
                        <span class="text-neutral-700">Harvard International School, Bhatoli
                        </span>
                    </div>
                </div>
                <span class="d-block border border-neutral-30 my-40 border-dashed"></span>
            </div>
        </div>
    </section>
    <!-- ================================ Instructor Details Section End ==================================== -->
@endsection
