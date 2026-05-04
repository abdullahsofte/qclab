<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SupportController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\IndustryController;
use App\Http\Controllers\Admin\SiteInfoController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SystemLogController;
use App\Http\Controllers\Admin\FooterMenuController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\VisitorLogController;
use App\Http\Controllers\Admin\OrderManageController;
use App\Http\Controllers\Admin\OrderStatusController;
use App\Http\Controllers\Admin\SystemErrorLogController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\SupportCategoryController;
use App\Http\Controllers\Website\ServiceRequestController;
use App\Http\Controllers\Admin\IndustriesCategoryController;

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

// Auth::routes();

Route::get('/max8483/layout', function () {
    return view('admins.layouts.sample');
});

Route::get('/',[LoginController::class,'loginPage'])->name('adminLogin')->middleware('AuthCheck');
Route::get('login',[LoginController::class,'loginPage'])->name('admin.login')->middleware('AuthCheck');
Route::post('login',[LoginController::class,'loginAction'])->name('admin.loginAction')->middleware('AuthCheck');
Route::get('logout',[LoginController::class,'logout'])->name('admin.logout');

Route::group(['middleware'=>'AdminAuth','as'=>'admin.'],function(){

    Route::post('image-upload',[DashboardController::class,'imgUpload'])->name('imageUpload');

    Route::group(['prefix'=>'dashboard','as'=>'dashboard'],function(){
        Route::get('/',[DashboardController::class,'index']);
    });

    Route::match(['get','post'],'/change-password',[AdminController::class,'changePassword'])->name('changepassword');

    // for comapany information
    Route::group(['prefix'=>'site-info','as'=>'siteInfo.'],function(){

        Route::get('/',[SiteInfoController::class,'index'])->name('index');

        Route::post('/',[SiteInfoController::class,'store'])->name('store');

    });

    // for role
    Route::group(['prefix'=>'role','as'=>'role.'],function(){

        Route::get('/',[RoleController::class,'index'])->name('index');

        Route::get('/status/change',[RoleController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[RoleController::class,'edit'])->name('edit');

        Route::post('/update',[RoleController::class,'update'])->name('update');

        Route::post('/',[RoleController::class,'store'])->name('store');

        Route::get('/create',[RoleController::class,'create'])->name('create');

        Route::delete('/{id}',[RoleController::class,'destroy'])->name('delete');
    });

    // for Module
    Route::group(['prefix'=>'module','as'=>'module.'],function(){

        Route::get('/',[ModuleController::class,'index'])->name('index');

        Route::get('/status/change',[ModuleController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[ModuleController::class,'edit'])->name('edit');

        Route::put('/update',[ModuleController::class,'update'])->name('update');

        Route::post('/',[ModuleController::class,'store'])->name('store');

        Route::get('/create',[ModuleController::class,'create'])->name('create');

        Route::delete('/{id}',[ModuleController::class,'destroy'])->name('delete');
    });



    // for permission entry
    Route::group(['prefix'=>'permission','as'=>'permission.'],function(){

        Route::get('/',[PermissionController::class,'index'])->name('index');

        Route::get('/status/change',[PermissionController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[PermissionController::class,'edit'])->name('edit');

        Route::post('/update',[PermissionController::class,'update'])->name('update');

        Route::post('/',[PermissionController::class,'store'])->name('store');

        Route::get('/create',[PermissionController::class,'create'])->name('create');

        Route::delete('/{id}',[PermissionController::class,'destroy'])->name('delete');
    });

     // for admins
    Route::group(['prefix'=>'admin','as'=>'admin.'],function(){

        Route::get('/',[AdminController::class,'index'])->name('index');

        Route::get('/status/change',[AdminController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[AdminController::class,'edit'])->name('edit');

        Route::post('/update',[AdminController::class,'update'])->name('update');

        Route::post('/',[AdminController::class,'store'])->name('store');

        Route::get('/create',[AdminController::class,'create'])->name('create');

        Route::delete('/{id}',[AdminController::class,'destroy'])->name('delete');

    });


     // for Sliders
    Route::group(['prefix'=>'slider','as'=>'slider.'],function(){

        Route::get('/',[SliderController::class,'index'])->name('index');

        Route::get('/status/change',[SliderController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[SliderController::class,'edit'])->name('edit');

        Route::post('/update',[SliderController::class,'update'])->name('update');

        Route::post('/',[SliderController::class,'store'])->name('store');

        Route::get('/create',[SliderController::class,'create'])->name('create');

        Route::delete('/{id}',[SliderController::class,'destroy'])->name('delete');

    });

     // for Banners
    Route::group(['prefix'=>'banner','as'=>'banner.'],function(){

        Route::get('/',[BannerController::class,'index'])->name('index');

        Route::get('/status/change',[BannerController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[BannerController::class,'edit'])->name('edit');

        Route::post('/update',[BannerController::class,'update'])->name('update');

        Route::post('/',[BannerController::class,'store'])->name('store');

        Route::get('/create',[BannerController::class,'create'])->name('create');

        Route::delete('/{id}',[BannerController::class,'destroy'])->name('delete');

    });

     // for Brands
    Route::group(['prefix'=>'brand','as'=>'brand.'],function(){

        Route::get('/',[BrandController::class,'index'])->name('index');

        Route::get('/status/change',[BrandController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[BrandController::class,'edit'])->name('edit');

        Route::post('/update',[BrandController::class,'update'])->name('update');

        Route::post('/',[BrandController::class,'store'])->name('store');

        Route::get('/create',[BrandController::class,'create'])->name('create');

        Route::delete('/{id}',[BrandController::class,'destroy'])->name('delete');

    });

       // for Clients
    Route::group(['prefix'=>'client','as'=>'client.'],function(){

        Route::get('/',[ClientController::class,'index'])->name('index');

        Route::get('/status/change',[ClientController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[ClientController::class,'edit'])->name('edit');

        Route::post('/update',[ClientController::class,'update'])->name('update');

        Route::post('/',[ClientController::class,'store'])->name('store');

        Route::get('/create',[ClientController::class,'create'])->name('create');

        Route::delete('/{id}',[ClientController::class,'destroy'])->name('delete');

    });
     // for service category
    Route::group(['prefix'=>'service_category','as'=>'service_category.'],function(){

        Route::get('/',[ServiceCategoryController::class,'index'])->name('index');

        Route::get('/status/change',[ServiceCategoryController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[ServiceCategoryController::class,'edit'])->name('edit');

        Route::post('/update',[ServiceCategoryController::class,'update'])->name('update');

        Route::post('/',[ServiceCategoryController::class,'store'])->name('store');

        Route::get('/create',[ServiceCategoryController::class,'create'])->name('create');

        Route::delete('/{id}',[ServiceCategoryController::class,'destroy'])->name('delete');

    });
      // route for services
    Route::group(['prefix' => 'services', 'as' => 'services.'], function () {

        Route::get('/', [ServiceController::class, 'index'])->name('index');

        Route::get('/status/change', [ServiceController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [ServiceController::class, 'edit'])->name('edit');

        Route::post('/update', [ServiceController::class, 'update'])->name('update');

        Route::post('/', [ServiceController::class, 'store'])->name('store');

        Route::get('/create', [ServiceController::class, 'create'])->name('create');

        Route::delete('/{id}', [ServiceController::class, 'destroy'])->name('delete');
    });

       // for industries_category
    Route::group(['prefix'=>'industries_category','as'=>'industries_category.'],function(){

        Route::get('/',[IndustriesCategoryController::class,'index'])->name('index');

        Route::get('/status/change',[IndustriesCategoryController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[IndustriesCategoryController::class,'edit'])->name('edit');

        Route::post('/update',[IndustriesCategoryController::class,'update'])->name('update');

        Route::post('/',[IndustriesCategoryController::class,'store'])->name('store');

        Route::get('/create',[IndustriesCategoryController::class,'create'])->name('create');

        Route::delete('/{id}',[IndustriesCategoryController::class,'destroy'])->name('delete');

    });

        // route for services
    Route::group(['prefix' => 'industry', 'as' => 'industry.'], function () {

        Route::get('/', [IndustryController::class, 'index'])->name('index');

        Route::get('/status/change', [IndustryController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [IndustryController::class, 'edit'])->name('edit');

        Route::post('/update', [IndustryController::class, 'update'])->name('update');

        Route::post('/', [IndustryController::class, 'store'])->name('store');

        Route::get('/create', [IndustryController::class, 'create'])->name('create');

        Route::delete('/{id}', [IndustryController::class, 'destroy'])->name('delete');
    });

       // for support category
    Route::group(['prefix'=>'support_category','as'=>'support_category.'],function(){

        Route::get('/',[SupportCategoryController::class,'index'])->name('index');

        Route::get('/status/change',[SupportCategoryController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[SupportCategoryController::class,'edit'])->name('edit');

        Route::post('/update',[SupportCategoryController::class,'update'])->name('update');

        Route::post('/',[SupportCategoryController::class,'store'])->name('store');

        Route::get('/create',[SupportCategoryController::class,'create'])->name('create');

        Route::delete('/{id}',[SupportCategoryController::class,'destroy'])->name('delete');

    });

        // route for supports
    Route::group(['prefix' => 'support', 'as' => 'support.'], function () {

        Route::get('/', [SupportController::class, 'index'])->name('index');

        Route::get('/status/change', [SupportController::class, 'changeStatus'])->name('status.change');

        Route::get('/{id}/edit', [SupportController::class, 'edit'])->name('edit');

        Route::post('/update', [SupportController::class, 'update'])->name('update');

        Route::post('/', [SupportController::class, 'store'])->name('store');

        Route::get('/create', [SupportController::class, 'create'])->name('create');

        Route::delete('/{id}', [SupportController::class, 'destroy'])->name('delete');
    });



    // for Unit
    Route::group(['prefix'=>'unit','as'=>'unit.'],function(){

        Route::get('/',[UnitController::class,'index'])->name('index');

        Route::get('/status/change',[UnitController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[UnitController::class,'edit'])->name('edit');

        Route::post('/update',[UnitController::class,'update'])->name('update');

        Route::post('/',[UnitController::class,'store'])->name('store');

        Route::get('/create',[UnitController::class,'create'])->name('create');

        Route::delete('/{id}',[UnitController::class,'destroy'])->name('delete');

    });



    // for Sizes
    Route::group(['prefix'=>'size','as'=>'size.'],function(){

        Route::get('/',[SizeController::class,'index'])->name('index');

        Route::get('/status/change',[SizeController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[SizeController::class,'edit'])->name('edit');

        Route::post('/update',[SizeController::class,'update'])->name('update');

        Route::post('/',[SizeController::class,'store'])->name('store');

        Route::get('/create',[SizeController::class,'create'])->name('create');

        Route::delete('/{id}',[SizeController::class,'destroy'])->name('delete');

    });

       // Main Category Routes
    Route::prefix('category/main')->name('category.main.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexMain'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editMain'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createMain'])->name('create');
    });

    // Sub Category Routes
    Route::prefix('category/sub')->name('category.sub.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexSub'])->name('index');
        Route::get('/{id}/edit',[CategoryController::class,'editSub'])->name('edit');
        Route::get('/create', [CategoryController::class, 'createSub'])->name('create');
    });

    // Sub-sub Category Routes
    Route::prefix('category/child')->name('category.child.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexChild'])->name('index');
        Route::get('/create', [CategoryController::class, 'createChild'])->name('create');
        Route::get('/{id}/edit',[CategoryController::class,'editChilde'])->name('edit');
    });

      // test Category Routes
    Route::prefix('category/test')->name('category.test.')->group(function () {
        Route::get('/', [CategoryController::class, 'indexTest'])->name('index');
        Route::get('/create', [CategoryController::class, 'createTest'])->name('create');
        Route::get('/{id}/edit',[CategoryController::class,'editTest'])->name('edit');
    });


    // Common Store / Update / Delete / Status
    Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
    Route::post('/category/update', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.delete');
    Route::get('/category/status/change', [CategoryController::class, 'changeStatus'])->name('category.status.change');
    Route::get('/category/load/child/category', [CategoryController::class, 'loadChildCategory'])->name('category.loadSubCategory');
    Route::get('/admin/category/get-subcategories', [CategoryController::class, 'getSubCategories'])->name('category.getSubCategories');
    Route::get('/admin/category/get-testcategories', [CategoryController::class, 'getTestCategories'])->name('category.getTestCategories');



    // for footer Menu
    Route::group(['prefix'=>'footer-menu','as'=>'footerMenu.'],function(){

        Route::get('/',[FooterMenuController::class,'index'])->name('index');

        Route::get('/status/change',[FooterMenuController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[FooterMenuController::class,'edit'])->name('edit');

        Route::post('/update',[FooterMenuController::class,'update'])->name('update');

        Route::post('/',[FooterMenuController::class,'store'])->name('store');

        Route::get('/create',[FooterMenuController::class,'create'])->name('create');

        Route::delete('/{id}',[FooterMenuController::class,'destroy'])->name('delete');

        Route::get('/load/child/menu',[FooterMenuController::class,'loadChildMenu'])->name('loadChildMenu');

    });

    // for footer Blog
    Route::group(['prefix'=>'blog','as'=>'blog.'],function(){

        Route::get('/',[BlogController::class,'index'])->name('index');

        Route::get('/status/change',[BlogController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[BlogController::class,'edit'])->name('edit');

        Route::post('/update',[BlogController::class,'update'])->name('update');

        Route::post('/',[BlogController::class,'store'])->name('store');

        Route::get('/create',[BlogController::class,'create'])->name('create');

        Route::delete('/{id}',[BlogController::class,'destroy'])->name('delete');

        Route::get('/load/child/menu',[BlogController::class,'loadChildMenu'])->name('loadChildMenu');

    });

    // for Customer
    Route::group(['prefix'=>'customer','as'=>'customer.'],function(){

        Route::get('/',[CustomerController::class,'index'])->name('index');

        Route::get('/status/change',[CustomerController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[CustomerController::class,'edit'])->name('edit');

        Route::post('/update',[CustomerController::class,'update'])->name('update');

        Route::post('/',[CustomerController::class,'store'])->name('store');

        Route::get('/create',[CustomerController::class,'create'])->name('create');

        Route::delete('/{id}',[CustomerController::class,'destroy'])->name('delete');

    });



    // for Products
    Route::group(['prefix'=>'product','as'=>'product.'],function(){

        Route::get('/',[ProductController::class,'index'])->name('index');

        Route::get('/status/change',[ProductController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[ProductController::class,'edit'])->name('edit');

        Route::post('/update',[ProductController::class,'update'])->name('update');

        Route::post('/',[ProductController::class,'store'])->name('store');

        Route::get('/create',[ProductController::class,'create'])->name('create');
        Route::delete('/{id}',[ProductController::class,'destroy'])->name('delete');

        Route::get('/stock-management',[ProductController::class,'stock'])->name('stock');

        Route::get('/review',[ProductController::class,'reviewList'])->name('reviewList');
        Route::get('/review/status/change',[ProductController::class,'reviewStatusChange'])->name('status.change.review');
        Route::delete('/review/{id}',[ProductController::class,'destroyReview'])->name('destroyReview');
        });





    // for Orders Status
    Route::group(['prefix'=>'order-status','as'=>'orderStatus.'],function(){

        Route::get('/',[OrderStatusController::class,'index'])->name('index');

        Route::get('/status/change',[OrderStatusController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[OrderStatusController::class,'edit'])->name('edit');

        Route::post('/update',[OrderStatusController::class,'update'])->name('update');

        Route::post('/',[OrderStatusController::class,'store'])->name('store');

        Route::get('/create',[OrderStatusController::class,'create'])->name('create');

        Route::delete('/{id}',[OrderStatusController::class,'destroy'])->name('delete');

    });

    // service request
    Route::group(['prefix'=>'service-request','as'=>'serviceRequest.'],function(){

        Route::get('/',[ServiceRequestController::class,'serviceRequest'])->name('index');

        Route::get('/status/change',[ServiceRequestController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[ServiceRequestController::class,'edit'])->name('edit');

        Route::post('/update',[ServiceRequestController::class,'update'])->name('update');

        Route::delete('/{id}',[ServiceRequestController::class,'destroy'])->name('delete');

    });



    // for System Log
    Route::group(['prefix'=>'system-log','as'=>'systemLog.'],function(){

        Route::get('/',[SystemLogController::class,'index'])->name('index');

    });


    // for System Error Log
    Route::group(['prefix'=>'system-error-log','as'=>'systemErrorLog.'],function(){

        Route::get('/',[SystemErrorLogController::class,'index'])->name('index');

    });


    // for Visitor Log
    Route::group(['prefix'=>'visitor-log','as'=>'visitorLog.'],function(){

        Route::get('/',[VisitorLogController::class,'index'])->name('index');

    });

    // for Item Log
    Route::group(['prefix'=>'item','as'=>'item.'],function(){

        Route::get('/',[ItemController::class,'index'])->name('index');

        Route::get('/status/change',[ItemController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[ItemController::class,'edit'])->name('edit');

        Route::post('/update',[ItemController::class,'update'])->name('update');

        Route::post('/',[ItemController::class,'store'])->name('store');

        Route::get('/create',[ItemController::class,'create'])->name('create');

        Route::delete('/{id}',[ItemController::class,'destroy'])->name('delete');

        Route::get('/load-item-features',[ItemController::class,'loadItemFeatures'])->name('loadItemFeatures');

    });



    //for About us
    // Route::group(['prefix' => 'about-us', 'as' => 'aboutUs.'],function (){
    //     Route::get('/', [AboutUsController::class, 'index'])->name('index');
    //     Route::post('/', [AboutUsController::class, 'store'])->name('store');
    // });

    //for Contact us
    Route::group(['prefix' => 'contact-us', 'as' => 'contactUs.'],function (){

        Route::get('/',[ContactUsController::class,'index'])->name('index');

        Route::get('/status/change',[ContactUsController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[ContactUsController::class,'edit'])->name('edit');

        Route::post('/update',[ContactUsController::class,'update'])->name('update');

        Route::post('/',[ContactUsController::class,'store'])->name('store');

        Route::get('/create',[ContactUsController::class,'create'])->name('create');

        Route::delete('/{id}',[ContactUsController::class,'destroy'])->name('delete');
    });

     // for footer Blog
    Route::group(['prefix'=>'project','as'=>'project.'],function(){

        Route::get('/',[ProjectController::class,'index'])->name('index');

        Route::get('/status/change',[ProjectController::class,'changeStatus'])->name('status.change');

        Route::get('/{id}/edit',[ProjectController::class,'edit'])->name('edit');

        Route::post('/update',[ProjectController::class,'update'])->name('update');

        Route::post('/',[ProjectController::class,'store'])->name('store');

        Route::get('/create',[ProjectController::class,'create'])->name('create');

        Route::delete('/{id}',[ProjectController::class,'destroy'])->name('delete');

        Route::get('/load/child/menu',[ProjectController::class,'loadChildMenu'])->name('loadChildMenu');

    });



    Route::group(['prefix'=>'order','as'=>'order.'], function(){

        Route::get('/',[OrderManageController::class,'index'])->name('index');

        Route::post('/status/update',[OrderManageController::class,'orderStatusUpdate'])->name('status.update');

        Route::get('/{order_no}/invoice/print',[OrderManageController::class,'printInvoice'])->name('invoice.print');

        Route::get('/{order_id}/status/log',[OrderManageController::class,'orderStatusLogs'])->name('statusLogs');

        Route::post('/change/status',[OrderManageController::class,'changeStatus'])->name('changeStatus');

    });


    Route::group(['prefix' => 'profile', 'as' => 'profile.'], function () {
        Route::get('/', [AdminController::class, 'profileDetails'])->name('details');
        Route::post('/update', [AdminController::class, 'updateProfile'])->name('update');
        Route::post('/update/avater', [AdminController::class, 'updateAvater'])->name('update.avater');
    });


    Route::group(['prefix'=>'dashboard','as'=>'dashboard.'],function(){
        Route::get('/analytics', [DashboardController::class,'analytics'])->name('analytics');
    });

});
