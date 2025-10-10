<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\BlogController;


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

// website simple route//
Route::group([] , function(){
Route::get('/', function () {
    return view('User.index');
})->name('index');
Route::get('/contact', function () {
    return view('User.contact');
})->name('contact');
Route::get('about', function () {
    return view('User.about');
})->name('abouts');
Route::get('blogdetails', function () {
    return view('User.blog-details');
})->name('blogsdtl');
Route::get('blog', function () {
    return view('User.blog');
})->name('blogs');
Route::get('booking', function () {
    return view('User.booking');
})->name('book');
Route::get('destination-details', function () {
    return view('User.destination-details');
})->name('D.details');
Route::get('destination', function () {
    return view('User.destinations');
})->name('destination');
Route::get('faq', function () {
    return view('User.faq');
})->name('faq');
Route::get('gallery', function () {
    return view('User.gallery');
})->name('gallery');
Route::get('privacy', function () {
    return view('User.privacy');
})->name('privacy');
Route::get('terms', function () {
    return view('User.terms');
})->name('terms');
Route::get('testimonials', function () {
    return view('User.testimonials');
})->name('test');

Route::get('toursdetails', function(){
 return view('User.Tdetails');
})->name('toursdetails');

Route::get('404', function () {
    return view('User.404');
})->name('404');


Route::get('tours', function(){

    return view('User.tours');
})->name('tours');


});

// Public routes
Route::get('/blogs', [BlogController::class, 'index'])->name('blogs');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');
Route::post('/blogs/{id}/comment', [BlogController::class, 'storeComment'])->name('blogs.comment');

// Admin routes (protect with auth & admin middleware)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function() {
    Route::get('/blogs', [BlogController::class, 'admin'])->name('admin.blogs.index');
    Route::get('/blogs/create', [BlogController::class, 'create'])->name('admin.blogs.create');
    Route::post('/blogs/store', [BlogController::class, 'store'])->name('admin.blogs.store');
    Route::get('/blogs/edit/{id}', [BlogController::class, 'edit'])->name('admin.blogs.edit');
    Route::post('/blogs/update/{id}', [BlogController::class, 'update'])->name('admin.blogs.update');
    Route::delete('/blogs/delete/{id}', [BlogController::class, 'destroy'])->name('admin.blogs.destroy');
});
//Contact Controllers//

Route::resource('contacts', ContactController::class);
Route::get('/admin/contacts', [ContactController::class, 'admin'])->name('admin.contacts.index');
    Route::get('/', [TestimonialController::class, 'User'])->name('index');


//testimonails//
Route::prefix('admin')->name('admin.')->group(function() {

    Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('testimonials/create', [TestimonialController::class, 'create'])->name('testimonials.create');
    Route::post('testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::get('testimonials/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::put('testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');
});;

//login Controllers //
Route::get('/login' , [LoginController::class , 'showpage'])->name('showpage');

Route::post('/login' , [LoginController::class , 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout']);

//admin controller //
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth' , 'admin']);


