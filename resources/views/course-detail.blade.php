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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center"> Courses Details</h1>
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
                                <span class="text-main-two-600"> Courses Details </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ==================== Breadcrumb End Here ==================== -->

    <!-- ============================== Course Details Section Start ============================== -->
    <section class="course-details py-120">
        <div class="container">
            <div class="row gy-4">
                <div class="col-xl-8">
                    <!-- Details Content Start -->
                    <div class="course-details__content border border-neutral-30 rounded-12 bg-main-25 p-12">
                        <img src="assets/images/thumbs/course-details-img.png" alt="" class="rounded-8 cover-img">
                        <div class="p-20">
                            <h2 class="mt-24 mb-24">Learn Python: From Beginner to Advanced</h2>
                            <p class="text-neutral-700">Unlock the power of Python, one of the most versatile and in-demand
                                programming languages today. This comprehensive course is designed for both beginners and
                                experienced programmers looking to enhance their skills. Whether you're aiming to start a
                                new career in software development, data analysis, or simply want to automate everyday
                                tasks, this course will provide you with the skills and knowledge you need to succeed.</p>
                            <span class="d-block border-bottom border-main-100 my-32"></span>
                            <h3 class="mb-16">What You Will Learn:</h3>
                            <ul class="list-dotted d-flex flex-column gap-24">
                                <li>Foundations of Python: Understand the basics of Python programming, including syntax,
                                    variables, and data types. Learn how to write, debug, and execute Python scripts.</li>
                                <li>Data Structures and Algorithms: Master Python's built-in data structures such as lists,
                                    dictionaries, and sets. Implement algorithms for sorting, searching, and manipulating
                                    data efficiently.</li>
                                <li>Object-Oriented Programming (OOP): Gain proficiency in OOP concepts like classes,
                                    objects, inheritance, and polymorphism, which are crucial for developing complex and
                                    modular programs.</li>
                                <li>File Handling and I/O Operations: Learn how to read from and write to files, manage file
                                    directories, and handle exceptions for robust file operations.</li>
                                <li>Libraries and Frameworks: Explore essential Python libraries such as NumPy, Pandas,
                                    Matplotlib, and Seaborn for data manipulation and visualization. Get an introduction to
                                    web frameworks like Flask and Django.</li>
                                <li>Data Science and Machine Learning: Dive into data analysis and visualization. Use
                                    Scikit-learn for building and evaluating machine learning models.</li>
                                <li>Project Development: Apply your skills in real-world scenarios with hands-on projects.
                                    Develop a comprehensive capstone project that showcases your mastery of Python.</li>
                            </ul>
                            <span class="d-block border-bottom border-main-100 my-32"></span>
                            <h4 class="mb-16">Why Choose This Course:</h4>
                            <ul class="list-dotted d-flex flex-column gap-24">
                                <li>Expert Instruction: Learn from Dr. Jane Smith, an experienced software developer and
                                    educator, who brings real-world insights and practical knowledge to the classroom.</li>
                                <li>Hands-On Learning: Engage in interactive exercises and projects that reinforce your
                                    learning and provide practical experience.</li>
                                <li>Flexible Learning: Study at your own pace with lifetime access to all course materials,
                                    including video lectures, coding exercises, and downloadable resources.</li>
                                <li>Comprehensive Curriculum: Cover all essential aspects of Python programming, from the
                                    basics to advanced topics, ensuring a well-rounded understanding of the language.</li>
                                <li>Supportive Community: Benefit from a supportive learning environment with access to the
                                    course forum, where you can ask questions, share insights, and collaborate with fellow
                                    learners.</li>
                            </ul>
                            <span class="d-block border-bottom border-main-100 my-32"></span>
                            <h5 class="mb-16">Ideal For:</h5>
                            <ul class="list-dotted d-flex flex-column gap-24">
                                <li>Beginners with no prior programming experience looking to start a career in software
                                    development or data science.</li>
                                <li>Intermediate programmers who want to deepen their understanding of Python and explore
                                    advanced topics.</li>
                                <li>Professionals seeking to automate tasks, analyze data, or develop web applications using
                                    Python.</li>
                            </ul>
                            <span class="d-block border-bottom border-main-100 my-32"></span>
                            <h6 class="mb-16">Enroll Today:</h6>
                            <ul class="list-dotted d-flex flex-column gap-24">
                                <li>Take the first step towards mastering Python. Enroll now and start your journey to
                                    becoming a proficient Python programmer!</li>
                            </ul>
                            <p class="mt-24 text-neutral-700">This detailed overview should give potential students a clear
                                understanding of what they can expect from the course and the benefits of enrolling. Feel
                                free to adjust any part of it to better fit your specific course offerings. Let me know if
                                you need further customization or additional details!</p>
                        </div>
                    </div>

                </div>
                <div class="col-xl-4">
                    <div class="course-details__sidebar border border-neutral-30 rounded-12 bg-white p-8">
                        <div class="border border-neutral-30 rounded-12 bg-main-25 p-24 bg-main-25">
                            <span class="text-neutral-700 text-lg mb-12">Price</span>
                            <div
                                class="flex-align align-items-start flex-wrap gap-8 border-bottom border-neutral-40 pb-24 mb-24">
                                <div class="flex-align gap-12 text-neutral-700">
                                    <span class="text-2xl d-flex"><i class="ph-bold ph-tag"></i></span>
                                    <span class="">From</span>
                                    <h2 class="mb-0">$99.99</h2>
                                </div>
                                <button type="button" class="text-neutral-500 text-sm" data-bs-toggle="tooltip"
                                    data-bs-placement="top" data-bs-title="Initial Price">
                                    <i class="ph-bold ph-info"></i>
                                </button>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"><i class="ph ph-watch"></i></span>
                                    <span class="text-neutral-700 text-lg fw-normal">Courses Title</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">Web Development</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i
                                            class="ph ph-video-camera"></i></span>
                                    <span class="text-neutral-700 text-lg fw-normal">Lessons</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">16 Videos</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"><i class="ph ph-globe"></i> </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Language</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">English</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-chart-pie"></i></span>
                                    <span class="text-neutral-700 text-lg fw-normal">Course Level</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">Beginner</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-star"></i> </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Reviews</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">4.7(5.5k)</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-question"></i> </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Quizzes</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">08</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-clock"></i> </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Duration</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">7 Weeks</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-users"></i> </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Students</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">2.5k</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-certificate"></i>
                                    </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Certifications</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">Yes</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-seal-percent"></i>
                                    </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Pass Percentage</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">88%</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-calendar-dot"></i>
                                    </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Deadline</span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">01 Jun, 2024</span>
                            </div>
                            <div class="border-bottom border-neutral-40 pb-24 mb-24 flex-between flex-wrap gap-16">
                                <div class="flex-align gap-12">
                                    <span class="text-neutral-700 text-2xl d-flex"> <i class="ph ph-user-circle"></i>
                                    </span>
                                    <span class="text-neutral-700 text-lg fw-normal">Instructor </span>
                                </div>
                                <span class="text-lg fw-medium text-neutral-700">Denial Lie</span>
                            </div>
                            <a href="contact.html" class="btn btn-main rounded-pill flex-center gap-8 mt-40">
                                See All Reviews
                                <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ============================== Course Details Section End ============================== -->

    <!-- ================================= Certificate Section Start ================================= -->
    <div class="certificate">
        <div class="container container--lg">
            <div class="certificate-box px-16 bg-main-600 rounded-16">
                <div class="container">
                    <div class="position-relative py-80">
                        <div class="row align-items-center">
                            <div class="col-xl-6">
                                <div class="certificate__content">
                                    <div class="flex-align gap-8 mb-16 wow bounceInDown">
                                        <span class="w-8 h-8 bg-white rounded-circle"></span>
                                        <h5 class="text-white mb-0">Get Certificate</h5>
                                    </div>
                                    <h2 class="text-white mb-40 fw-medium wow bounceIn">Get Quality Skills Certificate From
                                        the EduAll</h2>
                                    <a href="#"
                                        class="btn btn-white rounded-pill flex-align d-inline-flex gap-8 hover-bg-main-800 wow bounceInUp">
                                        Get Started Now
                                        <i class="ph-bold ph-arrow-up-right d-flex text-lg"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-xl-6 d-xl-block d-none">
                                <div class="certificate__thumb" data-aos="fade-up-left">
                                    <img src="assets/images/thumbs/certificate-img.png" alt="" data-tilt
                                        data-tilt-max="8" data-tilt-speed="500" data-tilt-perspective="5000"
                                        data-tilt-full-page-listening>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
