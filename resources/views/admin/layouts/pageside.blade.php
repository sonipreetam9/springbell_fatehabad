<style>
    .sidebar-panel li {
        font-weight: bold;
    }
</style>

<div class="sidebar clearfix">
    <ul class="sidebar-panel nav">
        <li class="sidetitle">Menu</li>
        <li><a href="{{ route('admin.main') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.main') }}") {
            echo 'active';
        } ?>"><span class="icon color5"><i
                        class="fa fa-home"></i></span>Home</a></li>

        <li><a href="{{ route('admin.about') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.about') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-list"></i></span>About us</a></li>
        <!-- <li><a href="sub_cat.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'sub_cat.php') {
            echo 'active';
        } ?>"><span class="icon color6"><i class="fa fa-list"></i></span>Add Product Sub Category</a></li> -->
        {{-- <li><a href="add_project.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'add_product.php') {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-product-hunt"></i></span>Add New Project</a></li>
        <li><a href="all_project.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'all_products.php') {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-product-hunt"></i></span>View All Project</a></li> --}}

        <li><a href="{{ route('admin.mandatory_heading.index') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.mandatory_heading.index') }}") {
            echo 'active';
        } ?>"><span
                    class="icon color6"><i class="fa fa-product-hunt"></i></span>Add Mandatory Disclosure Heading</a>
        </li>
        <li><a href="{{ route('admin.mandatory_disclosure_content.index') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.mandatory_disclosure_content.index') }}") {
            echo 'active';
        } ?>"><span
                    class="icon color6"><i class="fa fa-product-hunt"></i></span>Add Mandatory Disclosure Content</a>
        </li>
        <li><a href="{{ route('admin.mandatory_disclosure_content.view') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.mandatory_disclosure_content.view') }}") {
            echo 'active';
        } ?>"><span
                    class="icon color6"><i class="fa fa-product-hunt"></i></span>All Mandatory Disclosure Content</a>
        </li>
        <li><a href="{{ route('admin.staff.index') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.staff.index') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-product-hunt"></i></span>Add Teacher Details</a></li>
        <li><a href="{{ route('admin.gallery') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.gallery') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-product-hunt"></i></span>Add Gallery</a></li>
        <!--
    <li><a href="add_application.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'add_application.php') {
        echo 'active';
    } ?>"><span class="icon color6"><i class="fa fa-copy"></i></span>Add Applications</a></li>
    <li><a href="slider.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'slider.php') {
        echo 'active';
    } ?>"><span class="icon color6"><i class="fa fa-image"></i></span>Add Slider Images</a></li> -->

        <!-- <li><a href="add_robotic.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'add_robotic.php') {
            echo 'active';
        } ?>"><span class="icon color6"><i class="fa fa-product-hunt"></i></span>Add Robotic Solution</a></li>
    <li><a href="all_robotic.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'all_robotic.php') {
        echo 'active';
    } ?>"><span class="icon color6"><i class="fa fa-product-hunt"></i></span>All Robotic Solution</a></li> -->

        <li><a href="{{ route('admin.blog.index') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.blog.index') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-product-hunt"></i></span>Add Blog</a></li>
        <li><a href="{{ route('admin.blog.page') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.blog.page') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-product-hunt"></i></span>All Blog</a></li>
        <li><a href="{{ route('admin.review.index') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.review.index') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-product-hunt"></i></span>Add Review & Testmonial</a></li>
        <li><a href="{{ route('admin.rank.student.index') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.rank.student.index') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-product-hunt"></i></span>Top Rank Student</a></li>
        <!-- <li><a href="faq.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'faq.php') {
            echo 'active';
        } ?>"><span class="icon color6"><i class="fa fa-product-hunt"></i></span>Add Faq</a></li> -->
        <!-- <li><a href="sample_order.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'sample_order.php') {
            echo 'active';
        } ?>"><span class="icon color6"><i class="fa fa-product-hunt"></i></span>All Order Sample</a></li> -->
        <!--
    <li><a href="product_types.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'product_types.php') {
        echo 'active';
    } ?>"><span class="icon color6"><i class="fa fa-product-hunt"></i></span>Products Type</a></li>
    <li><a href="pdf_download_enq.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'pdf_download_enq.php') {
        echo 'active';
    } ?>"><span class="icon color6"><i class="fa fa-envelope"></i></span>PDF Download Enquery</a></li> -->
        <li><a href="{{ route('admin.contact.page') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.contact.page') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa fa-envelope"></i></span>Contact Form Details</a></li>
        <!-- <li><a href="subscribed_emails.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'subscribed_emails.php') {
            echo 'active';
        } ?>"><span class="icon color6"><i class="fa fa-envelope"></i></span>Subscribed Emails</a></li> -->

        <li><a href="{{ route('admin.logout') }}" class="<?php if (basename($_SERVER['PHP_SELF']) == "{{ route('admin.logout') }}") {
            echo 'active';
        } ?>"><span class="icon color6"><i
                        class="fa falist fa-power-off"></i></span>Logout</a></li>
    </ul>
</div>
