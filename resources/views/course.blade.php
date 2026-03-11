@extends('layouts.header')
@section('content')
    <!-- ==================== Breadcrumb Start Here ==================== -->
    <section class="breadcrumb py-120 bg-main-25 position-relative z-1 overflow-hidden">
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
                        <h1 class="breadcrumb__title display-4 fw-semibold text-center">All Class</h1>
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
                                <span class="text-main-two-600"> Classes </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================== Course Grid View Section Start ============================== -->
    <section class="course-grid-view py-120">
        <div class="course-area bg-img">
            <div class="container">
                <div class="team-wrapper col-md-12 col-sm-12">
                    <div class="info">
                        <h4 class="heading text-center" >Class</h4>
                        <table class="table table-responsive table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>Sr.No</th>
                                    <th>Class Name</th>
                                    <th>Total Student</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Nursery</td>
                                    <td>50</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>LKG (Lower Kindergarten)</td>
                                    <td>67</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>UKG (Upper Kindergarten)</td>
                                    <td>51</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>1st</td>
                                    <td>66</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>2nd</td>
                                    <td>47</td>
                                </tr>
                                <tr>
                                    <td>6</td>
                                    <td>3rd</td>
                                    <td>61</td>
                                </tr>
                                <tr>
                                    <td>7</td>
                                    <td>4th</td>
                                    <td>32</td>
                                </tr>
                                <tr>
                                    <td>8</td>
                                    <td>5th</td>
                                    <td>58</td>
                                </tr>
                                <tr>
                                    <td>9</td>
                                    <td>6th</td>
                                    <td>38</td>
                                </tr>
                                <tr>
                                    <td>10</td>
                                    <td>7th</td>
                                    <td>25</td>
                                </tr>
                                <tr>
                                    <td>11</td>
                                    <td>8th</td>
                                    <td>33</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ============================== Course Grid View Section End ============================== -->
@endsection
