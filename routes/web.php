<?php


use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Website\AboutUsController;
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Website\CheckoutController;
use App\Http\Controllers\Website\ContactUsController;
use App\Http\Controllers\Website\ServiceRequestController;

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

// for system clear

Route::get('/system-clear', function() {
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('clear-compiled');
    Artisan::call('optimize:clear');
    Artisan::call('storage:link');
    // Artisan::call('optimize');
    session()->flush('message','System Updated Successfully.');
    return redirect()->route('home');
});

// for websites end
Route::get('/', [WebsiteController::class, 'index'])->name('home');
Route::get('contact-us', [ContactUsController::class, 'contactUs'])->name('contactUs');
Route::post('/contact-us/store', [ContactUsController::class, 'store'])->name('contactUs.store');
// Roues/web.php
Route::get('/projects', [WebsiteController::class, 'projects'])->name('projects');
Route::get('/projects/{type}', [WebsiteController::class, 'projectType'])->name('projects.type');
Route::get('project/{slug}', [WebsiteController::class, 'projectDetails'])->name('projectDetails');

Route::get('/industries', [WebsiteController::class, 'industries'])->name('industries');
Route::get('/industries/{slug}', [WebsiteController::class, 'industryDynamic'])
    ->name('industry.dynamic');

Route::get('/services', [WebsiteController::class, 'services'])
    ->name('services');

Route::get('/services/{slug}', [WebsiteController::class, 'serviceDynamic'])
    ->name('services.dynamic');

// Route::get('services', [WebsiteController::class, 'service'])->name('service');
// Route::get('service/{slug}',[WebsiteController::class,'dynamicPage'])->name('dynamicPage');
// Route::get('/{category}/{service}', [WebsiteController::class, 'serviceDetails'])->name('service.details');

Route::get('dealers', [WebsiteController::class, 'dealers'])->name('dealers');
Route::get('outlet-deals', [WebsiteController::class, 'outletDeals'])->name('outletDeals');
Route::get('online-catalog', [WebsiteController::class, 'onlineCatalog'])->name('onlineCatalog');

Route::get('sitemap.xml',[WebsiteController::class,'sitemap'])->name('sitemap');

Route::get('sitemap/{page}.xml',[WebsiteController::class,'sitemapPage'])->name('sitemap.page');

Route::get('popular-products',[WebsiteController::class,'popularProducts'])->name('popularProducts');

Route::get('recent-sold-items',[WebsiteController::class,'recentSoldItems'])->name('recentSoldItems');

Route::get('special-products',[WebsiteController::class,'specialProducts'])->name('specialProducts');

Route::get('offers-products',[WebsiteController::class,'offersProducts'])->name('offersProducts');

Route::get('all-brands',[WebsiteController::class,'allBrands'])->name('allBrands');

Route::get('all-departments',[WebsiteController::class,'departmentsPage'])->name('departmentsPage');

Route::get('/terms-conditions', [WebsiteController::class, 'termsConditon'])->name('terms-conditions');

Route::get('/request-for-services',[ServiceRequestController::class,'requestForServices'])->name('requestForServices');

Route::post('/request-for-services/store',[ServiceRequestController::class, 'store'])->name('requestForServices.store');
Route::get('/about-us', [AboutUsController::class, 'aboutUs'])->name('aboutUs');
// Route::get('/compnay-history', [AboutUsController::class, 'companyHistory'])->name('aboutUs');

// Route::get('/faqs', [AboutUsController::class, 'faqs'])->name('faqs');

// Route::get('/newsletter', [AboutUsController::class, 'newsletter'])->name('newsletter');

Route::get('/privacy-policy', [AboutUsController::class, 'privacyPolicy'])->name('privacyPolicy');

Route::get('support',[WebsiteController::class,'support'])->name('support');
Route::get('support/{slug}',[WebsiteController::class,'supportdetails'])->name('supportdetails');

Route::get('blog',[WebsiteController::class,'blog'])->name('blog');
Route::get('{slug}',[WebsiteController::class,'blogPage'])->name('blog.details');
Route::get('articles/{slug}',[WebsiteController::class,'blogPage'])->name('article');

//for product filter by category
Route::post('/filter-products', [WebsiteController::class, 'productFilterByPrice'])->name('products.filter.by.price');

Route::post('/filter-products-for-category', [WebsiteController::class, 'productFilterByPriceForCategory'])->name('products.filter.by.price.category');

Route::post('/filter-products-by-category', [WebsiteController::class, 'productFilterByCategory'])->name('products.filter.by.category');

Route::post('/filter-products-by-brand', [WebsiteController::class, 'productFilterByBrand'])->name('products.filter.by.brand');
// for background calls start

Route::group(['prefix'=>'ajax','as'=>'ajax.'],function(){

    Route::get('child/categories',[WebsiteController::class,'getChildCategories'])->name('child.categories');

    Route::get('category/section',[WebsiteController::class,'getCategorySection'])->name('category.section');

    Route::get('brand/section',[WebsiteController::class,'getBrandSection'])->name('brand.section');

    Route::get('slider/section',[WebsiteController::class,'getSliderSection'])->name('slider.section');

    Route::get('tending-product/section',[WebsiteController::class,'getTendingProduct'])->name('tendingProduct.section');

    Route::get('random-product/section',[WebsiteController::class,'getRandomProduct'])->name('randomProduct.section');

    Route::get('add-to-cart',[CheckoutController::class,'addToCart'])->name('addToCart');

    Route::get('remove-from-cart',[CheckoutController::class,'removeItem'])->name('removeItem');

    Route::get('clear-cart',[CheckoutController::class,'clearCart'])->name('clearCart');

    Route::get('get-cart-info',[CheckoutController::class,'getCartInfo'])->name('getCartInfo');

    Route::get('reduct-product-quantity',[CheckoutController::class,'reductProductQuantity'])->name('reductProductQuantity');

    Route::get('increase-product-quantity',[CheckoutController::class,'increaseProductQuantity'])->name('increaseProductQuantity');

    Route::get('child/categories',[WebsiteController::class,'getChildCategories'])->name('child.categories');

    Route::get('/load/child/category',[WebsiteController::class,'loadChildCategory'])->name('loadSubCategory');

    Route::get('/load/delivery/areas',[CheckoutController::class,'loadDeliveryAreas'])->name('loadDeliveryAreas');

    Route::get('/add/to/white/list',[WebsiteController::class,'addToWhiteList'])->name('addToWhiteList');

    Route::get('/load/white/list',[WebsiteController::class,'loadFavoriteList'])->name('loadFavoriteList');

    Route::get('/store/visitor/log',[WebsiteController::class,'storeVisitLog'])->name('storeVisitLog');

Route::get('/cart-info', [CheckoutController::class, 'cartInfo'])->name('cartInfo'); // টোটাল আপডেটের জন্য

});

// for background calls end
Route::get('search/{search}',[WebsiteController::class,'searchProduct'])->name('productSearch');

Route::get('shopping/cart',[CheckoutController::class,'cartView'])->name('cart.view');
Route::get('/compare/products', [WebsiteController::class, 'comparePage'])->name('compare.page');

Route::post('/ajax/get-compare-products', [WebsiteController::class, 'getCompareProducts'])->name('ajax.getCompareProducts');

// Route::get('products/{slug}',[WebsiteController::class,'dynamicUrl'])->name('dynamicUrl');
// Route::get('products/{category}/{slug}',[WebsiteController::class,'dynamicUrl'])->name('subCategory');
// Route::get('product/{slug}',[WebsiteController::class,'productDetails'])->name('productDetails');
// Route::get('products/{categoryurl}/{slug}',[WebsiteController::class,'productDetails'])->name('productDetailsWithCategory');


Route::get('product/{slug}', [WebsiteController::class, 'productDetails'])->name('productDetails');
Route::get('{slug}', [WebsiteController::class, 'dynamicUrl'])->name('dynamicUrl');


