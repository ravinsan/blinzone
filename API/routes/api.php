<?php

use App\Http\Controllers\Api\Admin\VendorBankDetailController;
use App\Http\Controllers\Api\Admin\VendorAddressController;
use App\Http\Controllers\Api\Admin\DeliveryZoneController;
use App\Http\Controllers\Api\Frontend\FrontendController;
use App\Http\Controllers\Api\Admin\PermissionController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\CountryController;
use App\Http\Controllers\Api\Admin\ServiceController;
use App\Http\Controllers\Api\Admin\SeoPageController;
use App\Http\Controllers\Api\Admin\EnquiryController;
use App\Http\Controllers\Api\Admin\VendorController;
use App\Http\Controllers\Api\Admin\SliderController;
use App\Http\Controllers\Api\Admin\StateController;
use App\Http\Controllers\Api\Admin\AdminController;
use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\CityController;
use App\Http\Controllers\Api\Admin\UnitController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Admin\MenuController;
use App\Http\Controllers\Api\Admin\RoleController;
use App\Http\Controllers\Api\Admin\PageController;
use Illuminate\Support\Facades\Route;


// Admin API Routes
Route::prefix('admin')->group(function () {

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('api.auth')->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/profile', [AuthController::class, 'updateProfile']);
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::post("/change-password", [AuthController::class, 'changePassword']);

        //Category
        Route::prefix('categories')->group(function () 
        { 
            Route::get('/', [CategoryController::class, 'index']); 
            Route::post('/', [CategoryController::class, 'store']); 
            Route::get('/{id}', [CategoryController::class, 'show']); 
            Route::post('/{id}', [CategoryController::class, 'update']); 
            Route::delete('/{id}', [CategoryController::class, 'destroy']); 
            Route::get('/{id}/status', [CategoryController::class, 'changeStatus']); 
            Route::get('/sub-categories/{id}', [CategoryController::class, 'subCategories']);
        });
            Route::get('/parent-categories', [CategoryController::class, 'parentCategories']);

        // Unit
        Route::prefix('units')->group(function () 
        { 
            Route::get('/', [UnitController::class, 'index']); 
        });

        //Sliders
        Route::prefix('sliders')->group(function () 
        { 
            Route::get('/', [SliderController::class, 'index']); 
            Route::post('/', [SliderController::class, 'store']); 
            Route::get('/{id}', [SliderController::class, 'show']); 
            Route::post('/{id}', [SliderController::class, 'update']); 
            Route::delete('/{id}', [SliderController::class, 'destroy']); 
            Route::get('/{id}/status', [SliderController::class, 'changeStatus']); 
        });

        // Vendor
        Route::prefix('vendors')->group(function () {
            Route::get('/', [VendorController::class, 'index']);
            Route::post('/', [VendorController::class, 'store']);
            Route::get('/{id}', [VendorController::class, 'show']);
            Route::post('/{id}', [VendorController::class, 'update']);
            Route::delete('/{id}', [VendorController::class, 'destroy']);
            Route::get('/{id}/status', [VendorController::class, 'changeStatus']);
        });

        // Vendor Address
        Route::prefix('vendor-addresses')->group(function () {
            Route::get('/{vendor_id}', [VendorAddressController::class, 'index']);
            Route::post('/{vendor_id}', [VendorAddressController::class, 'store']);
            Route::get('/{id}/{vendor_id}', [VendorAddressController::class, 'show']);
            Route::post('/{id}/{vendor_id}', [VendorAddressController::class, 'update']);
            Route::delete('/{id}/{vendor_id}', [VendorAddressController::class, 'destroy']);
        });

        // Vendor Bank Detail
        Route::prefix('vendor-bank')->group(function () {
            Route::get('/{vendor_id}', [VendorBankDetailController::class, 'index']);
            Route::post('/{vendor_id}', [VendorBankDetailController::class, 'store']);
            Route::get('/{id}/{vendor_id}', [VendorBankDetailController::class, 'show']);
            Route::post('/{id}/{vendor_id}', [VendorBankDetailController::class, 'update']);
            Route::delete('/{id}/{vendor_id}', [VendorBankDetailController::class, 'destroy']);
        });

        // Country
        Route::prefix('countries')->group(function () {
            Route::get('/', [CountryController::class, 'index']);
            Route::post('/', [CountryController::class, 'store']);
            Route::get('/{id}', [CountryController::class, 'show']);
            Route::post('/{id}', [CountryController::class, 'update']);
            Route::delete('/{id}', [CountryController::class, 'destroy']);
        });

        // State
        Route::prefix('states')->group(function () {
            Route::get('/{country_id}', [StateController::class, 'index']);
            Route::post('/{country_id}', [StateController::class, 'store']);
            Route::get('/{id}/{country_id}', [StateController::class, 'show']);
            Route::post('/{id}/{country_id}', [StateController::class, 'update']);
            Route::delete('/{id}/{country_id}', [StateController::class, 'destroy']);
        });

        // City
        Route::prefix('cities')->group(function () {
            Route::get('/{state_id}', [CityController::class, 'index']);
            Route::post('/{state_id}', [CityController::class, 'store']);
            Route::get('/{id}/{state_id}', [CityController::class, 'show']);
            Route::post('/{id}/{state_id}', [CityController::class, 'update']);
            Route::delete('/{id}/{state_id}', [CityController::class, 'destroy']);
        });

        // Delivery Zone
        Route::prefix('delivery-zones')->group(function () {
            Route::get('/', [DeliveryZoneController::class, 'index']);
            Route::post('/', [DeliveryZoneController::class, 'store']);
            Route::get('/{id}', [DeliveryZoneController::class, 'show']);
            Route::post('/{id}', [DeliveryZoneController::class, 'update']);
            Route::delete('/{id}', [DeliveryZoneController::class, 'destroy']);
        });

        // Service
        Route::prefix('services')->group(function () {
            Route::get('/', [ServiceController::class, 'index']);
            Route::post('/', [ServiceController::class, 'store']);
            Route::get('/{id}', [ServiceController::class, 'show']);
            Route::post('/{id}', [ServiceController::class, 'update']);
            Route::delete('/{id}', [ServiceController::class, 'destroy']);
            Route::get('/{id}/status', [ServiceController::class, 'changeStatus']);
        });

        // Enquiry
        Route::prefix('enquiries')->group(function () {
            Route::get('/', [EnquiryController::class, 'index']);
            Route::post('/', [EnquiryController::class, 'store']);
            Route::get('/{id}', [EnquiryController::class, 'show']);
            Route::post('/{id}', [EnquiryController::class, 'update']);
            Route::delete('/{id}', [EnquiryController::class, 'destroy']);
            Route::get('/status/{id}/{status}', [EnquiryController::class, 'changeStatus']);
        });

        Route::resources([
            'menus'              => MenuController::class,
            'permissions'        => PermissionController::class,
            'roles'              => RoleController::class,
            'users'              => UserController::class,
            'seo-pages'          => SeoPageController::class,
            'pages'              => PageController::class,
        ]);

        /* Static Pages*/
        Route::get('pages/status/{id}', [PageController::class, 'changeStatus']);

        /* Menu */
        Route::post('/menus/parent-menu', [MenuController::class, 'fetchParentMenu']);
        Route::get('/menus/sub-menu/{menu_id}', [MenuController::class, 'fetchSubmenu']);
        Route::get('/menus-and-permissions', [MenuController::class, 'fetchMenusAndPermissions']);
        Route::get('/sidebar-menus', [MenuController::class, 'fetchSidebarMenus']);

        /* Permission */
        Route::get('/permissions/status/{id}', [PermissionController::class, 'statusChange']);

        /* User */
        Route::get('/users/status/{id}', [UserController::class, 'statusChange']);  
        Route::get('/dashboard-count', [AdminController::class, 'dashboard']);      

    });

});

// Frontend API Routes
Route::prefix('frontend')->group(function () {
    Route::middleware('frontend.api')->group(function () {

        Route::get('/categories', [FrontendController::class, 'categories']);
        Route::get('/category-with-services', [FrontendController::class, 'categoryWithServices']);
        Route::get('/category-name-list', [FrontendController::class, 'categoryNameList']);
        Route::get('/subcategories/{catslug}', [FrontendController::class, 'subcategories']);
        Route::get('/services/{serviceSlug}', [FrontendController::class, 'services']);
        Route::get('/service-list', [FrontendController::class, 'serviceList']);
        Route::get('/states/{countryId}', [FrontendController::class, 'states']);
        Route::get('/cities/{stateId}', [FrontendController::class, 'cities']);
        Route::post('/enquiry', [FrontendController::class, 'enquiry']);
        Route::get('/seo-page/{slug}', [FrontendController::class, 'seoPage']);
        Route::get('/pages/{slug}', [FrontendController::class, 'page']);
        Route::get('/search-services', [FrontendController::class, 'searchServices']);
        Route::post('/vendor-registration', [FrontendController::class, 'vendorRegistration']);
    });
});    