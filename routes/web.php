<?php

use App\Http\Controllers\FLR4Controller;
use App\Http\Controllers\Pur_SaleController;
use App\Http\Controllers\RetailSaleController;
use App\Http\Controllers\TPAnalysisController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyItemController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ChangeCompanyController;
use App\Http\Controllers\GlobalItemController;
use App\Http\Controllers\Flr3aController;
use App\Http\Controllers\DailySaleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserActivityController;
use App\Http\Controllers\mgmt\MgmtAdminController;
use App\Http\Controllers\mgmt\MgmtUserController;
use App\Http\Controllers\mgmt\QualityController;
use App\Http\Controllers\mgmt\BrandController;
use App\Http\Controllers\mgmt\SizeController;
use App\Http\Controllers\mgmt\HotelController;
use App\Http\Controllers\mgmt\TypeController;
use App\Http\Controllers\mgmt\UnitController;
use App\Http\Controllers\mgmt\CaseController;
use App\Http\Controllers\mgmt\DryDayController;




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
    // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    //profile
    Route::get('/profile', [UserController::class, 'index'])->name('profile');
    Route::put('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [UserController::class, 'destroy'])->name('profile.destroy');
    Route::delete('/userProfile/sessions/{id}', [UserController::class, 'destroySession'])->name('userSessions.destroy');


    Route::get('/changeCompany', [ChangeCompanyController::class, 'index'])->name('changeCompany');
    Route::post('/changeCompany', [ChangeCompanyController::class, 'store'])
        ->name('changeCompany.store');

    //ANCHOR - Management
    Route::group(['prefix' => 'mgmt'], function () {
        //admins
        Route::get('/admins', [MgmtAdminController::class, 'index'])->name('mgmt-admins');
        Route::post('/admins', [MgmtAdminController::class, 'store'])->name('mgmt-admins.store');
        Route::put('/admins/{id}', [MgmtAdminController::class, 'update'])->name('mgmt-admins.update');
        Route::post('/admins/delete', [MgmtAdminController::class, 'delete'])->name('mgmt-admins.delete');

        //users
        Route::get('/users', [MgmtUserController::class, 'index'])->name('mgmt-users');
        Route::get('/user/add', [MgmtUserController::class, 'create'])->name('mgmt-user.create');
        Route::get('/user/edit/{id}', [MgmtUserController::class, 'edit'])->name('mgmt-user.edit');
        Route::post('/users', [MgmtUserController::class, 'store'])->name('mgmt-user.store');
        Route::put('/users/{id}', [MgmtUserController::class, 'update'])->name('mgmt-user.update');
        Route::post('/users/delete', [MgmtUserController::class, 'delete'])->name('mgmt-user.delete');

        //hotels
        Route::get('/hotels', [HotelController::class, 'index'])->name('mgmt-hotels');
        Route::post('/hotel', [HotelController::class, 'store'])->name('mgmt-hotel.store');
        Route::put('/hotel/{id}', [HotelController::class, 'update'])->name('mgmt-hotel.update');
        Route::post('/hotel/delete', action: [HotelController::class, 'delete'])->name('mgmt-hotel.delete');

        //sizes
        Route::get('/sizes', [SizeController::class, 'index'])->name('mgmt-sizes');
        Route::post('/sizes', [SizeController::class, 'store'])->name('mgmt-sizes.store');
        Route::put('/sizes/{id}', [SizeController::class, 'update'])->name('mgmt-sizes.update');
        Route::post('/sizes/delete', [SizeController::class, 'delete'])->name('mgmt-sizes.delete');

        //quantities
        Route::get('/quality', [QualityController::class, 'index'])->name('mgmt-quality');
        Route::post('/quality', [QualityController::class, 'store'])->name('mgmt-quality.store');
        Route::put('/quality/{id}', [QualityController::class, 'update'])->name('mgmt-quality.update');
        Route::post('/quality/delete', [QualityController::class, 'delete'])->name('mgmt-quality.delete');

        //type
        Route::get('/types', [TypeController::class, 'index'])->name('mgmt-types');
        Route::post('/types', [TypeController::class, 'store'])->name('mgmt-types.store');
        Route::put('/types/{id}', [TypeController::class, 'update'])->name('mgmt-types.update');
        Route::post('/types/delete', [TypeController::class, 'delete'])->name('mgmt-types.delete');

        //brands
        Route::get('/brands', [BrandController::class, 'index'])->name('mgmt-brands');
        Route::post('/brands', [BrandController::class, 'store'])->name('mgmt-brands.store');
        Route::put('/brands/{id}', [BrandController::class, 'update'])->name('mgmt-brands.update');
        Route::post('/brands/delete', [BrandController::class, 'delete'])->name('mgmt-brands.delete');

        //unit
        Route::get('/units', [UnitController::class, 'index'])->name('mgmt-units');
        Route::post('/units', [UnitController::class, 'store'])->name('mgmt-units.store');
        Route::put('/units/{id}', [UnitController::class, 'update'])->name('mgmt-units.update');
        Route::post('/units/delete', [UnitController::class, 'delete'])->name('mgmt-units.delete');

        //case
        Route::get('/cases', [CaseController::class, 'index'])->name('mgmt-cases');
        Route::post('/cases', [CaseController::class, 'store'])->name('mgmt-cases.store');
        Route::put('/cases/{id}', [CaseController::class, 'update'])->name('mgmt-cases.update');
        Route::post('/cases/delete', action: [CaseController::class, 'delete'])->name('mgmt-cases.delete');

        //dryDay
        Route::get('/dryDay', [DryDayController::class, 'index'])->name('mgmt-dryDay');
        Route::post('/dryDay', [DryDayController::class, 'store'])->name('mgmt-dryDay.store');
        Route::put('/dryDay/{id}', [DryDayController::class, 'update'])->name('mgmt-dryDay.update');
        Route::post('/dryDay/delete', [DryDayController::class, 'delete'])->name('mgmt-dryDay.delete');

        Route::get('/mfgState', function () {
            return view('mgmt.mfgState');
        })->name('mfgState');
    });

    //Global Item
    Route::get('/getdata', [GlobalItemController::class, 'getdata'])->name('globalItem.getdata');
    Route::post('/checkName', [GlobalItemController::class, 'checkName'])->name('check.name');
    Route::post('/checkSCMcode', [GlobalItemController::class, 'checkSCMcode'])->name('check.scm');

    Route::group(['prefix' => 'globalItem'], function () {
        Route::get('/index', [GlobalItemController::class, 'index'])->name('globalItem');
        Route::get('/create', [GlobalItemController::class, 'create'])->name('globalItem.create');
        Route::post('/store', [GlobalItemController::class, 'store'])->name('globalItem.store');
        Route::get('/edit/{id}', [GlobalItemController::class, 'edit'])->name('globalItem.edit');
        Route::put('/update/{id}', [GlobalItemController::class, 'update'])->name('globalItem.update');
        Route::post('/delete', [GlobalItemController::class, 'delete'])->name('globalItem.delete');
    });

    //My Item
    Route::get('/getItems', [MyItemController::class, 'getItems'])->name('myItem.getItems');
    Route::get('/getItemDetail', [MyItemController::class, 'getItemDetail'])->name('myItem.getItemDetail');
    Route::get('/getMyItems', [MyItemController::class, 'getMyItems'])->name('myItem.getMyItems');

    Route::group(['prefix' => 'myItem'], function () {
        Route::get('/index', [MyItemController::class, 'index'])->name('myItem');
        Route::get('/create', [MyItemController::class, 'create'])->name('myItem.create');
        Route::post('/store', [MyItemController::class, 'store'])->name('myItem.store');
        Route::get('/edit/{id}', [MyItemController::class, 'edit'])->name('myItem.edit');
        Route::put('/update/{id}', [MyItemController::class, 'update'])->name('myItem.update');
        Route::post('/delete', [MyItemController::class, 'delete'])->name('myItem.delete');
    });

    //Purchase & Sale API
    Route::post('/autocomplete', [SearchController::class, 'autocomplete']);
    Route::post('/getSupplier', [SearchController::class, 'getSupplier'])->name('getSupplier');
    Route::post('/getEditPurchaseData', [SearchController::class, 'getPData'])->name('purchase.getPData');
    Route::post('/checkTP', [SearchController::class, 'checkTP'])->name('checkTP');
    Route::post('/getDryday', [SearchController::class, 'getDryday']);
    Route::post('/checkSales', [SearchController::class, 'checkSales']);
    Route::get('/show-history', [SearchController::class, 'showHistory'])->name('show.history');
    Route::get('/getItemStock', [SearchController::class, 'getItemStock'])->name('sale.getItemStock');
    Route::post('/getEditSaleData', [SearchController::class, 'getSData'])->name('sale.getSData');

    //Purchase
    Route::group(['prefix' => 'purchase'], function () {
        Route::get('/index', [PurchaseController::class, 'index'])->name('purchase');
        Route::get('/create', [PurchaseController::class, 'create'])->name('purchase.create');
        Route::post('/store', [PurchaseController::class, 'store'])->name('purchase.store');
        Route::get('/edit/{id}', [PurchaseController::class, 'edit'])->name('purchase.edit');
        Route::put('/update/{id}', [PurchaseController::class, 'update'])->name('purchase.update');
        Route::post('/delete', [PurchaseController::class, 'delete'])->name('purchase.delete');
    });

    //Sale
    Route::group(['prefix' => 'sale'], function () {
        Route::get('/index', [SaleController::class, 'index'])->name('sale');
        Route::get('/create', [SaleController::class, 'create'])->name('sale.create');
        Route::post('/store', [SaleController::class, 'store'])->name('sale.store');
        Route::get('/edit/{id}', [SaleController::class, 'edit'])->name('sale.edit');
        Route::put('/update/{id}', [SaleController::class, 'update'])->name('sale.update');
        Route::post('/delete', [SaleController::class, 'delete'])->name('sale.delete');
    });

    // Bulk TP Upload
    Route::group(['prefix' => 'Bulk-Upload'], function () {
        Route::get('/Purchase', [PurchaseController::class, 'bulkp'])->name('purchase.bulk');
        Route::get('/Sale', [SaleController::class, 'bulks'])->name('sale.bulk');
        Route::post('/processPExcel', [PurchaseController::class, 'processExcel'])->name('purchase.processExcel');
        Route::post('/processSExcel', [SaleController::class, 'processExcel'])->name('sale.processExcel');
        Route::post('/getSaleSample', [SaleController::class, 'getSale'])->name('sale.getSale');

    });


    Route::group(['prefix' => 'supplier'], function () {
        Route::get('/index', [SupplierController::class, 'index'])->name('supplier');
        Route::get('/create', [SupplierController::class, 'create'])->name('supplier.create');
        Route::post('/store', [SupplierController::class, 'store'])->name('supplier.store');
        Route::get('/edit/{id}', [SupplierController::class, 'edit'])->name('supplier.edit');
        Route::put('/update/{id}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::post('/delete', [SupplierController::class, 'delete'])->name('supplier.delete');
    });



    //Reports

    // userActivity
    Route::group(['prefix' => 'userActivity'], function () {
        Route::get('/index', [UserActivityController::class, 'index'])->name('userActivity');
        Route::post('/report', [UserActivityController::class, 'report'])->name('userActivity.report');
    });

    //flr3a
    Route::group(['prefix' => 'flr3a'], function () {
        Route::get('/index', [Flr3aController::class, 'index'])->name('flr3a.index');
        Route::post('/report', [Flr3aController::class, 'report'])->name('flr3a.report');
        Route::post('/tbqreport', [Flr3aController::class, 'report'])->name('newflr3a.report');
    });

    //dailySale
    Route::group(['prefix' => 'dailySale'], function () {
        Route::get('/index', [DailySaleController::class, 'index'])->name('dailySale');
        Route::post('/report', [DailySaleController::class, 'report'])->name('dailySale.report');
    });

    //purchase & sale
    Route::group(['prefix' => 'purchase-sale'], function () {
        Route::get('/index', [Pur_SaleController::class, 'index'])->name('pur-sale');
        Route::post('/report', [Pur_SaleController::class, 'report'])->name('pur-sale.report');
    });

    //Retail Sale
    Route::group(['prefix' => 'retailSale'], function () {
        Route::get('/index', [RetailSaleController::class, 'index'])->name('retailSale');
        Route::post('/report', [RetailSaleController::class, 'report'])->name('retailSale.report');
    });

    //Daily Sale (Bulk Ltr)
    Route::group(['prefix' => 'dailySaleBLR'], function () {
        Route::get('/index', [DailySaleController::class, 'indexBLR'])->name('dailySaleBLR');
        Route::post('/report', [DailySaleController::class, 'reportBLR'])->name('dailySale.reportBLR');
    });

    //TP Analysis
    Route::group(['prefix' => 'TPAnalysis'], function () {
        Route::get('/index', [TPAnalysisController::class, 'index'])->name('tpAnalysis');
        Route::post('/report', [TPAnalysisController::class, 'report'])->name('tpAnalysis.report');
    });

    //FLR 4
    Route::group(['prefix' => 'flr-4'], function () {
        Route::get('/index', [FLR4Controller::class, 'index'])->name('flr4');
        Route::post('/report', [FLR4Controller::class, 'report'])->name('flr4.report');
    });






    // Route::get('/flr3a/index', function () {
    //     return view('flr3a.index');
    // })->name('flr3a.index');


    // Route::get('/flr3a/report', function () {
    //     return view('flr3a.report');
    // })->name('flr3a.report');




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
