<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminAboutController;
use App\Http\Controllers\AdminContactDetailController;
use App\Http\Controllers\AdminIndexController;
use App\Http\Controllers\AdminMainController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\DisclosureController;
use App\Http\Controllers\PrincipalController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\RankStudentController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\AdminMandatoryDisclosureController;
use App\Http\Controllers\AdminRankStudentController;
use App\Http\Controllers\AdminStaffController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\AlumniController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


// -------- Main Frontend Routes -------- //
Route::get('/', [IndexController::class, 'IndexPage'])->name('index');
Route::get('/about', [AboutController::class, 'AboutPage'])->name('about');
Route::get('/courses', action: [CourseController::class, 'CoursePage'])->name('course');
Route::get('/course-detail', [CourseController::class, 'CourseDetail'])->name('course-details');
Route::get('/gallery', [GalleryController::class, 'GalleryPage'])->name('gallery');
Route::get('/staff', [StaffController::class, 'StaffPage'])->name('staff');
Route::get('/news', [NewsController::class, 'NewsPage'])->name('news');
Route::get('/news-detail/{id}', [NewsController::class, 'NewsDetailPage'])->name('news-detail');
Route::get('/blog', [BlogController::class, 'BlogPage'])->name('blog');
Route::get('/blog-detail/{id}', [BlogController::class, 'BlogDetailPage'])->name('blog-detail');
Route::get('/event', [EventController::class, 'EventPage'])->name('event');
Route::get('/event-detail/{id}', [EventController::class, 'EventDetailPage'])->name('event-details');
Route::get('/mandatory-disclosure', [DisclosureController::class, 'DisclosureIndex'])->name('disclosure');
Route::get('/principal', [PrincipalController::class, 'PrincipalIndex'])->name('principal');
Route::get('/rank-student', [RankStudentController::class, 'RankStudentIndex'])->name('rank.student');
Route::get('/alumni-student', [AlumniController::class, 'AlumniIndex'])->name('alumni.student');
Route::get('/alumni-details/{id}', [AlumniController::class, 'AlumniDetails'])->name('alumni.details');
Route::get('/contact', [ContactController::class, 'ContactPage'])->name('contact');
Route::POST('/contact-form', [ContactController::class, 'contact_form'])->name('contact.form');

// -------------- Admin route -------------- //


Route::get('/admin', [AdminIndexController::class, 'AdminIndex'])->name('admin.index');
Route::post('/admin/login', [AdminIndexController::class, 'AdminLogin'])->name('admin.login');
Route::get('/admin/logout', [AdminIndexController::class, 'AdminLogout'])->name('admin.logout');

Route::middleware(['admin'])->group(function () {

    Route::get('/admin/main', [AdminMainController::class, 'MainIndex'])->name('admin.main');

    // ***************  Admin About Routes  *************** //
    Route::get('/admin/about', [AdminAboutController::class, 'AdminAbout'])->name('admin.about');
    Route::post('/admin/create-about', [AdminAboutController::class, 'AdminAboutCreate'])->name('admin.about.create');
    Route::get('/admin/update-about/{id}', [AdminAboutController::class, 'AdminAboutUpdatePage'])->name('admin.about.update.page');
    Route::post('admin/about/update/{id}', [AdminAboutController::class, 'AdminAboutUpdate'])->name('admin.about.update');
    Route::delete('/admin/delete-about/{id}', [AdminAboutController::class, 'AdminAboutDelete'])->name('admin.about.delete');

    // ***************  Admin Gallery Routes  *************** //
    Route::get('/admin/gallery', [AdminGalleryController::class, 'AdminGallery'])->name('admin.gallery');
    Route::post('/admin/create-gallery', [AdminGalleryController::class, 'AdminGalleryCreate'])->name('admin.add.gallery');
    Route::delete('/admin/delete-gallery/{id}', [AdminGalleryController::class, 'AdminGalleryDelete'])->name('admin.delete.gallery');


    // ***************  Admin Blog Routes  *************** //
    Route::get('/admin/add-blog', [AdminBlogController::class, 'AdminBlog'])->name('admin.blog.index');
    Route::post('/admin/create-blog', [AdminBlogController::class, 'AdminBlogCreate'])->name('admin.blog.create');
    Route::get('/admin/blog', [AdminBlogController::class, 'AdminBlogView'])->name('admin.blog.page');
    Route::get('/admin/blog-detail/{id}', [AdminBlogController::class, 'AdminBlogDetail'])->name('admin.blog.detail');
    Route::post('/admin/blog-update/{id}', [AdminBlogController::class, 'AdminBlogUpdate'])->name('admin.blog.update');
    Route::delete('/admin/blog-delete/{id}', [AdminBlogController::class, 'AdminBlogDelete'])->name('admin.blog.delete');


    // ***************  Admin Mandatory Disclosure Routes  *************** //
    Route::get('/admin/mandatory-disclosure', [AdminMandatoryDisclosureController::class, 'AdminDisclosureIndex'])->name('admin.mandatory_heading.index');
    Route::post('/admin/create-mandatory-disclosure', [AdminMandatoryDisclosureController::class, 'AdminDisclosureCreate'])->name('admin.mandatory_heading.create');
    Route::delete('/admin/delete-mandatory-disclosure/{id}', [AdminMandatoryDisclosureController::class, 'AdminDisclosureDelete'])->name('admin.mandatory_heading.delete');


    // --------- Admin Mandatory Disclosure Content Routes --------- //
    Route::get('/admin/add-mandatory-disclosure-content', [AdminMandatoryDisclosureController::class, 'AdminDisclosureContentIndex'])->name('admin.mandatory_disclosure_content.index');
    Route::post('/admin/create-mandatory-disclosure-content', [AdminMandatoryDisclosureController::class, 'AdminDisclosureContentCreate'])->name('admin.mandatory_disclosure_content.create');
    Route::get('/admin/mandatory-disclosure-content', [AdminMandatoryDisclosureController::class, 'AdminDisclosureContentView'])->name('admin.mandatory_disclosure_content.view');
    Route::get('/admin/mandatory-disclosure-content-update-page/{id}', [AdminMandatoryDisclosureController::class, 'AdminDisclosureContentUpdateShow'])->name('admin.mandatory_disclosure_content.update.page');
    Route::post('/admin/mandatory-disclosure-content-update/{id}', [AdminMandatoryDisclosureController::class, 'AdminDisclosureContentUpdate'])->name('admin.mandatory_disclosure_content.update');
    Route::delete('/admin/mandatory-disclosure-content-delete/{id}', [AdminMandatoryDisclosureController::class, 'AdminDisclosureContentDelete'])->name('admin.mandatory_heading_content.delete');


    // ***************  Admin Staff Routes  *************** //
    Route::get('/admin/add-staff', [AdminStaffController::class, 'AdminStaff'])->name('admin.staff.index');
    Route::post('/admin/create-staff', [AdminStaffController::class, 'AdminStaffCreate'])->name('admin.add.staff');
    Route::get('/admin/staff-edit/{id}', [AdminStaffController::class, 'AdminStaffEdit'])->name('admin.edit.staff');
    Route::post('/admin/staff-update/{id}', [AdminStaffController::class, 'AdminStaffUpdate'])->name('admin.staff.update');
    Route::delete('/admin/staff-delete/{id}', [AdminStaffController::class, 'AdminStaffDelete'])->name('admin.staff.delete');


    // ***************  Admin Review Routes  *************** //
    Route::get('/admin/review', [AdminReviewController::class, 'AdminReview'])->name('admin.review.index');
    Route::post('/admin/create-review', [AdminReviewController::class, 'AdminReviewCreate'])->name('admin.add.review');
    Route::get('/admin/review-edit/{id}', [AdminReviewController::class, 'AdminReviewEdit'])->name('admin.review.edit');
    Route::post('/admin/review-update/{id}', [AdminReviewController::class, 'AdminReviewUpdate'])->name('admin.review.update');
    Route::delete('/admin/review-delete/{id}', [AdminReviewController::class, 'AdminReviewDelete'])->name('admin.review.delete');


    // ***************  Admin Rank Student Routes  *************** //
    Route::get('/admin/rank-student', [AdminRankStudentController::class, 'AdminIndex'])->name('admin.rank.student.index');
    Route::post('/admin/add-rank-student', [AdminRankStudentController::class, 'AdminAddRankStudent'])->name('admin.rank.student.create');
    Route::get('/admin/rank-student-edit/{id}', [AdminRankStudentController::class, 'AdminEditRankStudentView'])->name('admin.edit.student');
    Route::post('/admin/update-rank-student/{id}', [AdminRankStudentController::class, 'AdminUpdateRankStudent'])->name('admin.rank.student.update');
    Route::delete('/admin/rank-student-delete/{id}', [AdminRankStudentController::class, 'AdminDeleteRankStudent'])->name('admin.rank.student.delete');
    // ***************  Admin Contact Detail Routes  *************** //
    Route::get('/admin/contact-form', [AdminContactDetailController::class, 'AdminContactPage'])->name('admin.contact.page');
    Route::delete('/admin/contact-delete/{id}', [AdminContactDetailController::class, 'AdminDeleteContact'])->name('contact.delete');
});

