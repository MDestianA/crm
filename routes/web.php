<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaryawanContactsController;
use App\Http\Controllers\KaryawanCustomerController;
use App\Http\Controllers\KaryawanDashboardController;
use App\Http\Controllers\KaryawanProfilController;
use App\Http\Controllers\KaryawanNoteController;
use App\Http\Controllers\KaryawanActivityController;
use App\Http\Controllers\KaryawanTaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return redirect()->route('login');
})->name('home');


Route::redirect('/badges', '/badge');

Route::resource('customers', CustomerController::class)->middleware('auth');
Route::resource('contacts', ContactController::class)->middleware('auth');
Route::resource('activities', ActivityController::class)->middleware('auth');
Route::resource('tasks', TaskController::class)->middleware('auth');
Route::resource('notes', NoteController::class)->middleware('auth');
Route::resource('users', UserController::class)->middleware('auth');

Route::middleware('auth')->prefix('account')->group(function () {
    Route::get('/ecommerce', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware('auth')->prefix('karyawan')->group(function () {
    Route::get('/ecommerce', KaryawanDashboardController::class)->name('staff.ecommerce');

    Route::resource('customers', KaryawanCustomerController::class)
        ->names('karyawan.customers');

    Route::resource('contacts', KaryawanContactsController::class)
        ->names('karyawan.contacts');

    Route::resource('activities', KaryawanActivityController::class)
        ->names('karyawan.activities');

    Route::resource('tasks', KaryawanTaskController::class)
        ->names('karyawan.tasks');

    Route::resource('notes', KaryawanNoteController::class)
        ->names('karyawan.notes');

    Route::get('/profile', [KaryawanProfilController::class, 'edit'])
        ->name('karyawan.profile.edit');

    Route::patch('/profile', [KaryawanProfilController::class, 'update'])
        ->name('karyawan.profile.update');

    Route::delete('/profile', [KaryawanProfilController::class, 'destroy'])
        ->name('karyawan.profile.destroy');

    Route::put('/password', [PasswordController::class, 'update'])
        ->name('karyawan.password.update');
});


require __DIR__.'/auth.php';

// Route::get('/ecommerce', DashboardController::class)
//     ->middleware('auth')
//     ->name('ecommerce');

// Route::get('/calendar', function () {
//     return view('pages.calendar', ['title' => 'Calendar']);
// })->name('calendar');

// Route::get('/profile', function () {
//     return view('pages.profile', ['title' => 'Profile']);
// })->name('profile');

// Route::get('/form-elements', function () {
//     return view('pages.forms.form-elements', ['title' => 'Form Elements']);
// })->name('form-elements');

// Route::get('/basic-tables', function () {
//     return view('pages.tables.basic-tables', ['title' => 'Basic Tables']);
// })->name('basic-tables');

// Route::get('/blank', function () {
//     return view('pages.pages.blank', ['title' => 'Blank']);
// })->name('blank');

// Route::get('/error-404', function () {
//     return view('pages.errors.error-404', ['title' => 'Error 404']);
// })->name('error-404');

// Route::get('/line-chart', function () {
//     return view('pages.chart.line-chart', ['title' => 'Line Chart']);
// })->name('line-chart');

// Route::get('/bar-chart', function () {
//     return view('pages.chart.bar-chart', ['title' => 'Bar Chart']);
// })->name('bar-chart');

// Route::get('/signin', function () {
//     return view('pages.auth.signin', ['title' => 'Sign In']);
// })->name('signin');

// Route::get('/signup', function () {
//     return view('pages.auth.signup', ['title' => 'Sign Up']);
// })->name('signup');

// Route::get('/alerts', function () {
//     return view('pages.ui-elements.alerts', ['title' => 'Alerts']);
// })->name('alerts');

// Route::get('/avatars', function () {
//     return view('pages.ui-elements.avatars', ['title' => 'Avatars']);
// })->name('avatars');

// Route::get('/badge', function () {
//     return view('pages.ui-elements.badge', ['title' => 'Badges']);
// })->name('badge');

// Route::get('/buttons', function () {
//     return view('pages.ui-elements.buttons', ['title' => 'Buttons']);
// })->name('buttons');

// Route::get('/images', function () {
//     return view('pages.ui-elements.images', ['title' => 'Images']);
// })->name('images');

// Route::get('/videos', function () {
//     return view('pages.ui-elements.videos', ['title' => 'Videos']);
// })->name('videos');