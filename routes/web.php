<?php


use App\Http\Controllers\Frontend\IndexController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ModelGeneratorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Artisan;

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
Route::get('/test', function () {
   return view('test');
});



Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('optimize:clear');
    return '<h1>Cache facade value cleared</h1>';
});

Route::get('/route-cache', function () {
    $exitCode = Artisan::call('route:clear');
    return '<h1>Route facade value cleared</h1>';
});

Route::get('/', [IndexController::class, 'Home'])->name('home');
Route::get('/about-us', [IndexController::class, 'About'])->name('about-us');
Route::get('/services', [IndexController::class, 'Services'])->name('services');
Route::get('/services/{service}', [IndexController::class, 'ServiceDetails'])->name('service.details');
Route::get('/products', [IndexController::class, 'Products'])->name('products');
Route::get('/blogs', [IndexController::class, 'Blogs'])->name('blogs');
Route::get('/blog/{blog_slug}', [IndexController::class, 'BlogDetails'])->name('blog.details');
Route::get('/portfolio', [IndexController::class, 'Portfolio'])->name('portfolio');
Route::get('/career', [IndexController::class, 'Career'])->name('career');
Route::post('/career', [IndexController::class, 'CareersubmitApplication'])->name('career.send');
Route::get('/contact-us', [IndexController::class, 'Contact'])->name('contact-us');
Route::post('/contact-us', [IndexController::class, 'ContactSend'])->name('contact.send');

Route::get('/thank-you', [IndexController::class, 'Thankyou'])->name('thank-you');


require __DIR__ . '/admin.php';
require __DIR__ . '/auth.php';


Route::get('/dashboard', [ProfileController::class, 'UserDashboard'])->middleware(['auth'])->name('dashboard');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
