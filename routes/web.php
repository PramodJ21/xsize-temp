<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\mgmt\MgmtAdminController;
use App\Http\Controllers\mgmt\MgmtUserController;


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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [AuthController::class, 'index'])->name('login');
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/registration', [AuthController::class, 'registration'])->name('registration');

// Route::get('/userLogin', [AuthController::class, 'userIndex'])->name('userLogin');
// Route::get('/userRegister', [AuthController::class, 'userRegister'])->name('userRegister');
// Route::post('/userAuthenticate', [AuthController::class, 'userAuthenticate'])->name('userAuthenticate');
// Route::post('/userRegistration', [AuthController::class, 'userRegistration'])->name('userRegistration');

// Route::middleware('redirectIfAuthenticated')->group(function () {
//     Route::get('/', [AuthController::class, 'userIndex'])->name('userLogin');
//     Route::get('/login', [AuthController::class, 'index'])->name('login');
//     Route::get('/userLogin', [AuthController::class, 'userIndex'])->name('userLogin');
//     Route::get('/register', [AuthController::class, 'register'])->name('register');
//     Route::get('/userRegister', [AuthController::class, 'userRegister'])->name('userRegister');
// });


// Route::group(['middleware' => 'multi.auth'], function () {
//     Route::get('/dashboard', function () {
//         return view('dashboard');
//     })->name('dashboard');

//     Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// });


Route::group(['middleware' => 'auth:admin'], function () {
    // Route::group(['middleware' => 'multi.auth'], function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    // ANCHOR - user profile
    // Route::group(['prefix' => 'profile'], function () {
    // Route::get('/profile/adminProfile', [AdminController::class, 'index'])->name('adminProfile');
    // Route::put('/profile', [AdminController::class, 'update'])->name('profile.update');
    // Route::put('/profile/password', [AdminController::class, 'updatePassword'])->name('password.update');
    // Route::delete('/profile', [AdminController::class, 'destroy'])->name('profile.destroy');
    // Route::delete('/adminProfile/sessions/{id}', [AdminController::class, 'destroySession'])->name('adminSessions.destroy');

    Route::get('/profile', [UserController::class, 'index'])->name('profile');
    Route::put('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [UserController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/userProfile/sessions/{id}', [UserController::class, 'destroySession'])->name('userSessions.destroy');
    // });

    // ANCHOR - user profile
    // Route::group(['prefix' => 'user'], function () {
    // });

    //ANCHOR - Management
    Route::group(['prefix' => 'mgmt'], function () {
        //admins
        Route::get('/admins', [MgmtAdminController::class, 'index'])->name('mgmt-admins');
        Route::post('/admins', [MgmtAdminController::class, 'store'])->name('mgmt-admins.store');
        Route::put('/admins/{id}', [MgmtAdminController::class, 'update'])->name('mgmt-admins.update');
        Route::delete('/admins/delete', [MgmtAdminController::class, 'delete'])->name('mgmt-admins.delete');

        //users
        Route::get('/users', [MgmtUserController::class, 'index'])->name('mgmt-users');
        Route::post('/users', [MgmtUserController::class, 'store'])->name('mgmt-users.store');
        Route::put('/users/{id}', [MgmtUserController::class, 'update'])->name('mgmt-users.update');
        Route::delete('/users/delete', [MgmtUserController::class, 'delete'])->name('mgmt-users.delete');

        Route::get('/hotels', function () {
            return view('mgmt.hotels');
        })->name('hotels');
        Route::get('/brands', function () {
            return view('mgmt.brands');
        })->name('brands');
        Route::get('/types', function () {
            return view('mgmt.types');
        })->name('types');

        Route::get('/unit', function () {
            return view('mgmt.unit');
        })->name('unit');


        Route::get('/dryDay', function () {
            return view('mgmt.dryDay');
        })->name('dryDay');

        Route::get('/mfgState', function () {
            return view('mgmt.mfgState');
        })->name('mfgState');

        Route::get('/quality', function () {
            return view('mgmt.quality');
        })->name('quality');
    });

    Route::get('/globalItem/index', function () {
        return view('globalItem.index');
    })->name('globalItem.index');

    Route::get('/globalItem/create', function () {
        return view('globalItem.create');
    })->name('globalItem.create');
});
