<?php

use App\Http\Controllers\AvatarController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public marketing + marketplace
|--------------------------------------------------------------------------
*/
Route::get('/', [\App\Http\Controllers\Public\HomeController::class, 'index'])->name('home');
Route::get('/pricing', [\App\Http\Controllers\Public\HomeController::class, 'pricing'])->name('pricing');
Route::get('/marketplace', [\App\Http\Controllers\Public\MarketplaceController::class, 'index'])->name('marketplace');
Route::get('/avatar', [AvatarController::class, 'initials'])->name('avatar.initials');

// Static pages
Route::view('/terms', 'public.terms')->name('terms');
Route::view('/privacy', 'public.privacy')->name('privacy');

/*
|--------------------------------------------------------------------------
| Authentication (guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:6,1'); // rate-limit login

    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])
        ->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Email verification
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')->name('verification.send');

    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard.redirect');
});

/*
|--------------------------------------------------------------------------
| Public booking flow (per business)  — placed after auth so /register etc. win
|--------------------------------------------------------------------------
*/
Route::prefix('{business:slug}')->group(function () {
    Route::get('/', [\App\Http\Controllers\Public\BusinessPageController::class, 'show'])->name('business.page');
    Route::get('/book/{service:slug}', [\App\Http\Controllers\Public\BookingController::class, 'create'])->name('booking.create');
    Route::get('/book/{service:slug}/slots', [\App\Http\Controllers\Public\BookingController::class, 'slots'])->name('booking.slots');
    Route::post('/book/{service:slug}', [\App\Http\Controllers\Public\BookingController::class, 'store'])
        ->middleware('throttle:20,1')->name('booking.store');
    Route::get('/confirmed/{reference}', [\App\Http\Controllers\Public\BookingController::class, 'confirmed'])->name('booking.confirmed');
})->where(
    'business',
    '^(?!(login|register|dashboard|admin|business|staff|customer|chat|pricing|marketplace|webhooks|email|avatar|terms|privacy|logout|forgot-password|reset-password)$).+'
);

/*
|--------------------------------------------------------------------------
| Customer area
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role_is:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [\App\Http\Controllers\Customer\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [\App\Http\Controllers\Customer\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [\App\Http\Controllers\Customer\BookingController::class, 'cancel'])->name('bookings.cancel');
});

/*
|--------------------------------------------------------------------------
| Business (tenant) area — tenant scope active
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role_is:business_owner'])->prefix('business')->name('business.')->group(function () {
    Route::get('/onboarding', [\App\Http\Controllers\Business\OnboardingController::class, 'show'])->name('onboarding');
    Route::post('/onboarding', [\App\Http\Controllers\Business\OnboardingController::class, 'store'])->name('onboarding.store');

    Route::middleware('tenant')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Business\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('services', \App\Http\Controllers\Business\ServiceController::class)->except(['show']);

        Route::get('/staff', [\App\Http\Controllers\Business\StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [\App\Http\Controllers\Business\StaffController::class, 'store'])->name('staff.store');
        Route::delete('/staff/{staff}', [\App\Http\Controllers\Business\StaffController::class, 'destroy'])->name('staff.destroy');

        Route::get('/bookings', [\App\Http\Controllers\Business\BookingController::class, 'index'])->name('bookings.index');
        Route::patch('/bookings/{booking}', [\App\Http\Controllers\Business\BookingController::class, 'updateStatus'])->name('bookings.status');
    });
});

/*
|--------------------------------------------------------------------------
| Staff area — tenant scope active
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role_is:staff', 'tenant'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Staff\DashboardController::class, 'index'])->name('dashboard');
    Route::patch('/bookings/{booking}/complete', [\App\Http\Controllers\Staff\DashboardController::class, 'complete'])->name('bookings.complete');
});

/*
|--------------------------------------------------------------------------
| Super admin area
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role_is:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/businesses', [\App\Http\Controllers\Admin\BusinessController::class, 'index'])->name('businesses.index');
    Route::patch('/businesses/{business}/status', [\App\Http\Controllers\Admin\BusinessController::class, 'updateStatus'])->name('businesses.status');
    Route::post('/businesses/{business}/impersonate', [\App\Http\Controllers\Admin\BusinessController::class, 'impersonate'])->name('businesses.impersonate');
    Route::post('/stop-impersonating', [\App\Http\Controllers\Admin\BusinessController::class, 'stopImpersonating'])->name('stop-impersonating');

    Route::get('/plans', [\App\Http\Controllers\Admin\PlanController::class, 'index'])->name('plans.index');
    Route::post('/plans', [\App\Http\Controllers\Admin\PlanController::class, 'store'])->name('plans.store');
});

/*
|--------------------------------------------------------------------------
| Chat + notifications (any authenticated user)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [ChatController::class, 'send'])->name('chat.send');
    Route::post('/chat/{conversation}/typing', [ChatController::class, 'typing'])->name('chat.typing');
    Route::post('/chat/with/{business:slug}', [ChatController::class, 'startWithBusiness'])->name('chat.start');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
});

/*
|--------------------------------------------------------------------------
| Payment gateway webhooks (CSRF-exempt via bootstrap/app.php)
|--------------------------------------------------------------------------
*/
Route::post('/webhooks/{gateway}', [\App\Http\Controllers\Webhooks\PaymentWebhookController::class, 'handle'])
    ->where('gateway', 'stripe|paypal|razorpay')
    ->name('webhooks.payment');
