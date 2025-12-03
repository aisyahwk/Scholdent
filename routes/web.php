<?php

use App\Http\Controllers\RegistrantsController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return view('home');
})->name('home');

// Signup
Route::get('/signup', [UserController::class, 'showSignup'])
    ->name('signup')
    ->middleware('isGuest');

Route::post('/signup', [UserController::class, 'signupStore'])
    ->name('signup.store')
    ->middleware('isGuest');

// Login
Route::get('/login', [UserController::class, 'showLogin']) //unt
    ->name('login')
    ->middleware('isGuest');

Route::post('/login', [UserController::class, 'loginSubmit'])
    ->name('login.process')
    ->middleware('isGuest');

//Logout
Route::get('/logout', [UserController::class, 'logout'])
    ->name('logout')->middleware('auth');

// Admin
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    // Route::get('/dashboard', function () {
    //     return view('admin.dashboard');
    // })->name('dashboard');
    Route::get('/registrants', [RegistrantsController::class, 'index'])->name('registrants.index');
    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('index');
        Route::delete('/delete/{id}', [ContactController::class, 'destroy'])->name('destroy');
        Route::post('/reply/{id}', [ContactController::class, 'reply'])->name('reply');
    });
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');


    // Admin Users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index'); // admin.users.index
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'storeAdmin'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::get('/export', [UserController::class, 'exportExcel'])->name('export');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [UserController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/datatables', [UserController::class, 'dataForDatatables'])->name('datatables');
        Route::get('/export-pdf', [UserController::class, 'exportPdf'])->name('exportPdf');
    });

    Route::prefix('scholarships')->name('scholarships.')->group(function () {
        Route::get('/', [ScholarshipController::class, 'index'])->name('index'); // admin.users.index
        Route::get('/create', [ScholarshipController::class, 'create'])->name('create');
        Route::post('/store', [ScholarshipController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScholarshipController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [ScholarshipController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [ScholarshipController::class, 'destroy'])->name('delete');
        Route::get('/trash', [ScholarshipController::class, 'trash'])->name('trash');
        Route::get('/export', [ScholarshipController::class, 'exportExcel'])->name('export');
        Route::patch('/restore/{id}', [ScholarshipController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [ScholarshipController::class, 'deletePermanent'])->name('delete_permanent');
        Route::put('/nonaktif/{id}', [ScholarshipController::class, 'nonAktif'])->name('nonaktif');
        Route::get('/datatables', [ScholarshipController::class, 'dataForDatatables'])->name('datatables');
        Route::get('/export-pdf', [ScholarshipController::class, 'exportPdf'])->name('exportPdf');
    });

    Route::prefix('registrants')->name('registrants.')->group(function () {
        Route::get('/', [RegistrantsController::class, 'index'])->name('index');
        Route::get('/datatables', [RegistrantsController::class, 'dataForDatatables'])->name('datatables');
        Route::get('/create', [RegistrantsController::class, 'create'])->name('create');
        Route::post('/store', [RegistrantsController::class, 'store'])->name('store');
        Route::get('/show/{id}', [RegistrantsController::class, 'show'])->name('show'); // <--- tambahkan ini
        Route::get('/edit/{id}', [RegistrantsController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [RegistrantsController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [RegistrantsController::class, 'destroy'])->name('delete');

        Route::get('/trash', [RegistrantsController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [RegistrantsController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [RegistrantsController::class, 'deletePermanent'])->name('delete_permanent');

        Route::get('/export', [RegistrantsController::class, 'exportExcel'])->name('export');
        Route::get('/export-pdf', [RegistrantsController::class, 'exportPdf'])->name('exportPdf');
    });

    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('index');

    });
    // Route::prefix('dashboard')->name('dashboard.')->name('admin.')->group(function(){
// Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
// });

});

Route::prefix('/user')->name('user.')->group(function () {
    Route::get('/registrants', function () {
        return view('home');
    })->name('home');

    Route::get('/announcements', [UserController::class, 'announcements'])->name('announcements');


    Route::prefix('/category')->name('category.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/show/{id}', [CategoryController::class, 'show'])->name('show'); //detail beasiswa
        Route::get('/register/{id}', [CategoryController::class, 'registerForm'])->name('register.form'); // form register
        Route::post('/register/{id}/store', [CategoryController::class, 'store'])->name('store'); // proses submit
        Route::get('/my-registrants', [CategoryController::class, 'myRegistrants'])
            ->name('my-registrants');
    });

    // User Contact
    Route::middleware(['auth'])->group(function () {
        Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
        Route::get('/history', [ContactController::class, 'history'])->name('history.history');
    });



});

