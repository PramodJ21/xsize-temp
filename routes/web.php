<?php

use App\Http\Controllers\RoleController;
use App\Http\Controllers\SizeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\mgmt\MgmtAdminController;
use App\Http\Controllers\mgmt\MgmtUserController;
use App\Http\Controllers\PermissionController;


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


Route::group(['middleware' => 'auth:admin'], function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


    Route::get('/profile', [UserController::class, 'index'])->name('profile');
    Route::put('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [UserController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/userProfile/sessions/{id}', [UserController::class, 'destroySession'])->name('userSessions.destroy');

    //ANCHOR - Management
    Route::group(['prefix' => 'mgmt'], function () {
        //admins
        Route::get('/admins', [MgmtAdminController::class, 'index'])->name('mgmt-admins');
        Route::post('/admins', [MgmtAdminController::class, 'store'])->name('mgmt-admins.store');
        Route::put('/admins/{id}', [MgmtAdminController::class, 'update'])->name('mgmt-admins.update');
        Route::post('/admins/delete', [MgmtAdminController::class, 'delete'])->name('mgmt-admins.delete');

        //users
        Route::get('/users', [MgmtUserController::class, 'index'])->name('mgmt-users');
        Route::post('/users', [MgmtUserController::class, 'store'])->name('mgmt-users.store');
        Route::put('/users/{id}', [MgmtUserController::class, 'update'])->name('mgmt-users.update');
        Route::delete('/users/delete', [MgmtUserController::class, 'delete'])->name('mgmt-users.delete');

        //sizes
        Route::get('/sizes', [SizeController::class, 'index'])->name('mgmt-sizes');
        Route::post('/sizes', [SizeController::class, 'store'])->name('mgmt-sizes.store');
        Route::put('/sizes/{id}', [SizeController::class, 'update'])->name('mgmt-sizes.update');
        Route::delete('/sizes/delete', [SizeController::class, 'delete'])->name('mgmt-users.delete');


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

    Route::get('/globalItem/edit', function () {
        return view('globalItem.edit');
    })->name('globalItem.edit');

    Route::get('/myItemList/index', function () {
        return view('myItemList.index');
    })->name('myItemList.index');

    Route::get('/myItemList/create', function () {
        return view('myItemList.create');
    })->name('myItemList.create');

    Route::get('/myItemList/edit', function () {
        return view('myItemList.edit');
    })->name('myItemList.edit');


    Route::get('/sale/index', function () {
        return view('sale.index');
    })->name('sale.index');

    Route::get('/sale/create', function () {
        return view('sale.create');
    })->name('sale.create');




    //ANCHOR - Roles & Permissions
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::put('/permissions/{id}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('/permissions/delete', [PermissionController::class, 'delete'])->name('permissions.delete');

    Route::get('/roles', [RoleController::class, 'index'])->name('roles');
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/edit/{id}', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/delete', [RoleController::class, 'delete'])->name('roles.delete');
});
