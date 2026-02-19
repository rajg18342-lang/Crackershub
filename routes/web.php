<?php

use App\Http\Controllers\CrackerController;
use Illuminate\Support\Facades\Route;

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


// Home Page
Route::get('/', function () {
    return view('home');
});

// Price List (Indha route dhaan unga products-ah kaatum)
Route::get('/price-list', [CrackerController::class, 'index']);

// Matha dummy pages (Nalaiku design pannuvom)
Route::get('/about', function () {
    return view('about');
});
// 1. Family Pack Route
Route::get('/family-pack', function () {
    return view('layouts.family_pack');
}); // <--- This closing brace MUST be here

Route::get('/gallery', function () {
    return view('layouts.gallery');
});
// 3. Blog Route
Route::get('/blog', function () {
    return view('blog'); // Idhu 'views/blog.blade.php'-ah thedum
});

Route::get('/contact', function () {
    return view('contact');
});
