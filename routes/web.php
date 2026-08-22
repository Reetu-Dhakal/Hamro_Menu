<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\QrController;

use App\Http\Controllers\Customer\CustomerRestaurantController;
use App\Http\Controllers\Customer\CustomerMenuController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Customer\CustomerReviewController;
use App\Http\Controllers\Customer\CustomerFavoriteController;
use App\Http\Controllers\Customer\CustomerSearchController;

use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\RestaurantController as OwnerRestaurantController;
use App\Http\Controllers\Owner\CategoryController as OwnerCategoryController;
use App\Http\Controllers\Owner\MenuItemController as OwnerMenuItemController;
use App\Http\Controllers\Owner\TableController as OwnerTableController;
use App\Http\Controllers\Owner\OrderController as OwnerOrderController;
use App\Http\Controllers\Owner\StaffController as OwnerStaffController;
use App\Http\Controllers\Owner\PostController as OwnerPostController;
use App\Http\Controllers\Owner\AnalyticsController as OwnerAnalyticsController;
use App\Http\Controllers\Owner\SubscriptionController as OwnerSubscriptionController;
use App\Http\Controllers\Owner\OnboardingController;

use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Manager\ManagerOrderController;

use App\Http\Controllers\Staff\StaffDashboardController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminPlanController;
use App\Http\Controllers\Admin\AdminFeatureController;
use App\Http\Controllers\Admin\AdminRestaurantController;
use App\Http\Controllers\Admin\AdminSubscriptionController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\VerificationController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/restaurants', [LandingController::class, 'restaurants'])->name('landing.restaurants');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('landing.pricing');
Route::get('/how-it-works', [LandingController::class, 'howItWorks'])->name('landing.how-it-works');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| QR Code Redirect
|--------------------------------------------------------------------------
*/

Route::get('/qr/{restaurantSlug}/table/{tableCode}', [QrController::class, 'handle'])->name('qr.handle');

/*
|--------------------------------------------------------------------------
| Customer-Facing Routes
|--------------------------------------------------------------------------
*/

Route::get('/discover', [CustomerRestaurantController::class, 'index'])->name('customer.restaurants');
Route::get('/search', [CustomerSearchController::class, 'search'])->name('customer.search');
Route::get('/{slug}', [CustomerRestaurantController::class, 'show'])->name('customer.restaurant.show');
Route::get('/{slug}/menu', [CustomerMenuController::class, 'index'])->name('customer.menu');
Route::get('/{slug}/menu/{itemSlug}', [CustomerMenuController::class, 'show'])->name('customer.menu.show');

/*
|--------------------------------------------------------------------------
| Customer Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/favorites/toggle', [CustomerFavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/my-orders', [CustomerOrderController::class, 'myOrders'])->name('customer.my-orders');
});

/*
|--------------------------------------------------------------------------
| Cart Routes (Session-Based, Guest-Friendly)
|--------------------------------------------------------------------------
*/

Route::get('/{slug}/cart', [CustomerOrderController::class, 'cart'])->name('customer.cart');
Route::post('/{slug}/cart/add', [CustomerOrderController::class, 'addToCart'])->name('customer.cart.add');
Route::post('/{slug}/cart/update', [CustomerOrderController::class, 'updateCart'])->name('customer.cart.update');
Route::post('/{slug}/cart/remove', [CustomerOrderController::class, 'removeFromCart'])->name('customer.cart.remove');

/*
|--------------------------------------------------------------------------
| Customer Order Routes
|--------------------------------------------------------------------------
*/

Route::get('/{slug}/checkout', [CustomerOrderController::class, 'checkout'])->name('customer.checkout');
Route::post('/{slug}/order/place', [CustomerOrderController::class, 'placeOrder'])->name('customer.order.place');
Route::get('/{slug}/order/{order}/payment', [CustomerOrderController::class, 'payment'])->name('customer.payment');
Route::post('/{slug}/order/{order}/pay', [CustomerOrderController::class, 'processPayment'])->name('customer.payment.process');
Route::get('/{slug}/order/{order}/confirmation', [CustomerOrderController::class, 'confirmation'])->name('customer.order.confirmation');
Route::get('/{slug}/order/{order}/track', [CustomerOrderController::class, 'track'])->name('customer.order.track');

/*
|--------------------------------------------------------------------------
| Customer Review Routes
|--------------------------------------------------------------------------
*/

Route::post('/{slug}/review', [CustomerReviewController::class, 'store'])->name('customer.review.store');

/*
|--------------------------------------------------------------------------
| Dashboard Routes (Authenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {

    /*
    |----------------------------------------------------------------------
    | Owner Routes
    |----------------------------------------------------------------------
    */

    Route::prefix('owner')->name('owner.')->middleware('role:restaurant_owner')->group(function () {
        Route::get('/', [OwnerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/restaurant/edit', [OwnerRestaurantController::class, 'edit'])->name('restaurant.edit');
        Route::put('/restaurant', [OwnerRestaurantController::class, 'update'])->name('restaurant.update');
        Route::post('/restaurant/branding', [OwnerRestaurantController::class, 'updateBranding'])->name('restaurant.branding');

        Route::get('/categories', [OwnerCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [OwnerCategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [OwnerCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [OwnerCategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('/categories/reorder', [OwnerCategoryController::class, 'reorder'])->name('categories.reorder');

        Route::get('/menu-items', [OwnerMenuItemController::class, 'index'])->name('menu-items.index');
        Route::post('/menu-items', [OwnerMenuItemController::class, 'store'])->name('menu-items.store');
        Route::put('/menu-items/{menuItem}', [OwnerMenuItemController::class, 'update'])->name('menu-items.update');
        Route::delete('/menu-items/{menuItem}', [OwnerMenuItemController::class, 'destroy'])->name('menu-items.destroy');
        Route::post('/menu-items/{menuItem}/toggle', [OwnerMenuItemController::class, 'toggleAvailability'])->name('menu-items.toggle');
        Route::post('/menu-items/reorder', [OwnerMenuItemController::class, 'reorder'])->name('menu-items.reorder');

        Route::get('/tables', [OwnerTableController::class, 'index'])->name('tables.index');
        Route::post('/tables', [OwnerTableController::class, 'store'])->name('tables.store');
        Route::put('/tables/{table}', [OwnerTableController::class, 'update'])->name('tables.update');
        Route::delete('/tables/{table}', [OwnerTableController::class, 'destroy'])->name('tables.destroy');
        Route::post('/tables/{table}/qr', [OwnerTableController::class, 'generateQr'])->name('tables.qr');
        Route::get('/tables/{table}/qr/download', [OwnerTableController::class, 'downloadQr'])->name('tables.qr.download');
        Route::post('/tables/{table}/toggle', [OwnerTableController::class, 'toggleStatus'])->name('tables.toggle');

        Route::get('/orders', [OwnerOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OwnerOrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{order}/status', [OwnerOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('/orders/{order}/cancel', [OwnerOrderController::class, 'cancel'])->name('orders.cancel');

        Route::get('/staff', [OwnerStaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [OwnerStaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{staff}', [OwnerStaffController::class, 'update'])->name('staff.update');
        Route::delete('/staff/{staff}', [OwnerStaffController::class, 'destroy'])->name('staff.destroy');
        Route::post('/staff/{staff}/toggle', [OwnerStaffController::class, 'toggleStatus'])->name('staff.toggle');

        Route::get('/posts', [OwnerPostController::class, 'index'])->name('posts.index');
        Route::post('/posts', [OwnerPostController::class, 'store'])->name('posts.store');
        Route::put('/posts/{post}', [OwnerPostController::class, 'update'])->name('posts.update');
        Route::delete('/posts/{post}', [OwnerPostController::class, 'destroy'])->name('posts.destroy');
        Route::post('/posts/{post}/pin', [OwnerPostController::class, 'togglePin'])->name('posts.pin');

        Route::get('/analytics', [OwnerAnalyticsController::class, 'index'])->name('analytics.index');

        Route::get('/subscription', [OwnerSubscriptionController::class, 'index'])->name('subscription.index');
        Route::post('/subscription/change', [OwnerSubscriptionController::class, 'changePlan'])->name('subscription.change');
        Route::post('/subscription/cancel', [OwnerSubscriptionController::class, 'cancel'])->name('subscription.cancel');
    });

    /*
    |----------------------------------------------------------------------
    | Manager Routes
    |----------------------------------------------------------------------
    */

    Route::prefix('manager')->name('manager.')->middleware('role:manager')->group(function () {
        Route::get('/', [ManagerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [ManagerOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{order}/status', [ManagerOrderController::class, 'updateStatus'])->name('orders.status');
    });

    /*
    |----------------------------------------------------------------------
    | Staff Routes
    |----------------------------------------------------------------------
    */

    Route::prefix('staff')->name('staff.')->middleware('role:staff')->group(function () {
        Route::get('/', [StaffDashboardController::class, 'index'])->name('dashboard');
        Route::post('/orders/{order}/status', [StaffDashboardController::class, 'updateStatus'])->name('orders.status');
    });

    /*
    |----------------------------------------------------------------------
    | Admin Routes
    |----------------------------------------------------------------------
    */

    Route::prefix('admin')->name('admin.')->middleware('role:super_admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/plans', [AdminPlanController::class, 'index'])->name('plans.index');
        Route::get('/plans/create', [AdminPlanController::class, 'create'])->name('plans.create');
        Route::post('/plans', [AdminPlanController::class, 'store'])->name('plans.store');
        Route::get('/plans/{plan}/edit', [AdminPlanController::class, 'edit'])->name('plans.edit');
        Route::put('/plans/{plan}', [AdminPlanController::class, 'update'])->name('plans.update');
        Route::delete('/plans/{plan}', [AdminPlanController::class, 'destroy'])->name('plans.destroy');

        Route::get('/features', [AdminFeatureController::class, 'index'])->name('features.index');
        Route::post('/features', [AdminFeatureController::class, 'store'])->name('features.store');
        Route::put('/features/{feature}', [AdminFeatureController::class, 'update'])->name('features.update');
        Route::delete('/features/{feature}', [AdminFeatureController::class, 'destroy'])->name('features.destroy');

        Route::get('/restaurants', [AdminRestaurantController::class, 'index'])->name('restaurants.index');
        Route::get('/restaurants/{restaurant}', [AdminRestaurantController::class, 'show'])->name('restaurants.show');
        Route::post('/restaurants/{restaurant}/toggle-active', [AdminRestaurantController::class, 'toggleActive'])->name('restaurants.toggle-active');
        Route::post('/restaurants/{restaurant}/toggle-featured', [AdminRestaurantController::class, 'toggleFeatured'])->name('restaurants.toggle-featured');

        Route::get('/subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::get('/subscriptions/{subscription}', [AdminSubscriptionController::class, 'show'])->name('subscriptions.show');

        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');

        Route::get('/verifications', [VerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifications/{restaurant}', [VerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{restaurant}/approve', [VerificationController::class, 'approve'])->name('verifications.approve');
        Route::put('/verifications/{restaurant}/reject', [VerificationController::class, 'reject'])->name('verifications.reject');
    });

    /*
    |----------------------------------------------------------------------
    | Onboarding Routes
    |----------------------------------------------------------------------
    */

    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding');
    Route::post('/onboarding/restaurant', [OnboardingController::class, 'storeRestaurant'])->name('onboarding.restaurant');
    Route::post('/onboarding/verification', [OnboardingController::class, 'storeVerification'])->name('onboarding.verification');
    Route::post('/onboarding/branding', [OnboardingController::class, 'storeBranding'])->name('onboarding.branding');
    Route::post('/onboarding/plan', [OnboardingController::class, 'selectPlan'])->name('onboarding.plan');
    Route::post('/onboarding/category', [OnboardingController::class, 'storeMenuCategory'])->name('onboarding.category');
    Route::post('/onboarding/items', [OnboardingController::class, 'storeMenuItem'])->name('onboarding.items');
    Route::post('/onboarding/tables', [OnboardingController::class, 'storeTables'])->name('onboarding.tables');
    Route::post('/onboarding/complete', [OnboardingController::class, 'complete'])->name('onboarding.complete');

    Route::get('/owner/verification-pending', function () {
        $restaurant = auth()->user()->ownedRestaurants()->first();
        return view('owner.verification-pending', compact('restaurant'));
    })->name('owner.verification-pending');
});
