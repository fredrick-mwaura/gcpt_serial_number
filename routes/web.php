<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\HomeController;

use Spatie\Honeypot\ProtectAgainstSpam;

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    return "success!";
    
});

Route::get('/', function () {
    return view('index');
});
// Main pages
Route::get('/home', [HomeController::class, 'home'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/references', [HomeController::class, 'references'])->name('references');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Legal pages
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');

// Contact form submission
Route::post('/contact', [App\Http\Controllers\MessageController::class, 'store'])->name('messages.store');

// Admin routes
Route::middleware(['auth'])->group(function () {
    // Message routes
    Route::get('/admin/messages', [App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/admin/messages/{message}', [App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    
    // Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});

Route::get('login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// // Registration Routes...
// Route::get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
// Route::post('register', 'Auth\RegisterController@register');


// Password Reset Routes...
Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset']);

Route::get('/our-gallery', [HomeController::class, 'galleryFront'])->name('gallery');
Route::post('/Sendemail', [HomeController::class, 'Sendemail'])->name('Sendemail')->middleware(ProtectAgainstSpam::class);

Route::post('/confirm_sno', [HomeController::class, 'confirm_sno'])->name('confirm_sno')->middleware(ProtectAgainstSpam::class);

Route::group(['middleware' => 'auth'], function () {
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/admin/index', [HomeController::class, 'AdminIndex'])->name('admin.index');
Route::post('/admin/store', [HomeController::class, 'AdminStore'])->name('admin.store');
Route::delete('/admin/destroy/', [HomeController::class, 'AdminDestroy'])->name('admin.destroy');
Route::patch('/admin/update/', [HomeController::class, 'AdminUpdate'])->name('admin.update');
Route::get('/admin/gallery/', [HomeController::class, 'gallery'])->name('admin.gallery');
Route::post('/admin/gallery/store', [HomeController::class, 'galleryStore'])->name('admin.gallery.store');
Route::get('/admin/gallery/destroy/{id}', [HomeController::class, 'galleryDestroy'])->name('admin.gallery.destroy');

Route::resource('serialnumber', App\Http\Controllers\SerialNumberController::class);

Route::get('profile', function(){
    return view('profile');
});

/* View Composer*/
View::composer(['*'], function($view){
    
    $user = Auth::user();
    $view->with('user',$user);
    

    

});
});

