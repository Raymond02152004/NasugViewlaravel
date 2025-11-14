<?php

use Illuminate\Support\Facades\Route;

// Auth
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SocialAuthController;

// Admin
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ImportFileController;
use App\Http\Controllers\Admin\BusinessOwnerAccountController;
use App\Http\Controllers\Admin\AdminManagePostController;
use App\Http\Controllers\Admin\SystemConfigController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\ProvinceController;
use App\Http\Controllers\Admin\MunicipalityController;
use App\Http\Controllers\Admin\NegosyoCenterController;



// Consumer
use App\Http\Controllers\Consumer\HomeController;
use App\Http\Controllers\Consumer\NotificationController;
use App\Http\Controllers\Consumer\MarketplaceController;
use App\Http\Controllers\Consumer\ConsumerController;
use App\Http\Controllers\Consumer\PostController;
use App\Http\Controllers\Consumer\ProfileController;

// Negosyo (note the capital N in namespace)
use App\Http\Controllers\Negosyo\AnalyticsController;
use App\Http\Controllers\Negosyo\EventController;
use App\Http\Controllers\Negosyo\CertificateController;
use App\Http\Controllers\Negosyo\NegosyoController;
use App\Http\Controllers\Negosyo\GoogleFormsAuthController;


// Business (owners)
use App\Http\Controllers\Business\BusinessController;
use App\Http\Controllers\Business\BusinessHomeController;
use App\Http\Controllers\Business\BusinessNotificationController;
use App\Http\Controllers\Business\BusinessMarketplaceController;
use App\Http\Controllers\Business\BusinessProfileController;
use App\Http\Controllers\Business\BusinessPostController;
use App\Http\Controllers\Business\PostingController;

use App\Models\Post;

/*
|--------------------------------------------------------------------------
| Public & Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login-submit', [LoginController::class, 'loginSubmit'])->name('login.submit');
Route::post('/register-submit', [LoginController::class, 'registerSubmit'])->name('register.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('auth/{provider}', [SocialAuthController::class, 'redirect']);
Route::get('auth/{provider}/callback', [SocialAuthController::class, 'callback']);

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth.session'])->name('admin.')->group(function () {
    // Manage Accounts
    Route::get('/account', [AccountController::class, 'showImportPage'])->name('account');
    Route::get('/accountlist', [AccountController::class, 'showAccountList'])->name('accountlist');
    Route::post('/import', [AccountController::class, 'importAccounts'])->name('import.account');
    Route::get('/view-imported-file/{filename}', [AccountController::class, 'viewImportedFile'])->name('viewimportedfile');
    Route::post('/delete-selected', [AccountController::class, 'deleteSelected'])->name('deleteSelected');

    // Business Accounts
    Route::get('/businesslist', [AccountController::class, 'showBusinessList'])->name('businesslist');
    Route::get('/business-accounts', [BusinessOwnerAccountController::class, 'index'])->name('businessaccounts');
    Route::post('/business-accounts/{signup_id}/reset-password', [BusinessOwnerAccountController::class, 'sendPasswordReset'])->name('businessaccounts.resetpassword');

    // System Configuration (Regions)
    Route::get('/systemconfig', [RegionController::class, 'index'])->name('systemconfig');

    // Manage Posts
    Route::get('/manage-posts', [AdminManagePostController::class, 'index'])->name('posts.manage');
    Route::post('/manage-posts/{id}/approve', [AdminManagePostController::class, 'approve'])->name('posts.approve');
    Route::post('/manage-posts/{id}/reject', [AdminManagePostController::class, 'reject'])->name('posts.reject');
    Route::get('/manage-posts/{id}/view', [AdminManagePostController::class, 'view'])->name('posts.view');

    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // Provinces (full page)
    Route::resource('provinces', ProvinceController::class)->except(['show']);

    // Municipalities (full page per province)
    Route::resource('municipalities', MunicipalityController::class)->except(['show']);

    // ---- Negosyo Centers ----
    // Custom index (per municipality)
    Route::get('/negosyo-centers/municipality/{municipalityId}', [NegosyoCenterController::class, 'index'])
        ->name('negosyocenters.index');

    // Show a specific center
    Route::get('/negosyo-centers/{id}', [NegosyoCenterController::class, 'show'])
        ->name('negosyo-centers.show');

    // Resource (exclude index/show/store because store is handled by RegionController)
    Route::resource('negosyo-centers', NegosyoCenterController::class)
        ->except(['index','show','store']);

    // ✅ Single POST route for the Add Negosyo Center modal
    Route::post('/negosyo-centers', [RegionController::class, 'store'])
        ->name('negosyo-centers.store');

    // JSON for cascading selects
    Route::get('/api/provinces', [ProvinceController::class, 'apiByRegion'])->name('api.provinces');
    Route::get('/api/municipalities', [MunicipalityController::class, 'apiByProvince'])->name('api.municipalities');
});




Route::prefix('negosyo')->name('negosyo.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AnalyticsController::class, 'index'])->name('dashboard');

    // Certificates
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificate');
    Route::get('/certificates/designer', [CertificateController::class, 'designer'])->name('certificate.designer');
    Route::post('/certificates/save', [CertificateController::class, 'store'])->name('certificate.save');
    Route::delete('/certificates/{certificate_id}', [CertificateController::class, 'destroy'])->name('certificate.destroy');

    // --- Events ---
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event_id}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::get('/events/{event_id}', [EventController::class, 'show'])->name('events.show');
    Route::delete('/events/{event_id}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');

    // ✅ Export (HARD-CODED) — correct path & name (no double prefix)
    Route::get('/events/{eventId}/export/tabulation', [EventController::class, 'exportTabulation'])
        ->name('events.export.tabulation');   // final name = negosyo.events.export.tabulation
    Route::get('/events/{eventId}/tabulation', [EventController::class, 'viewTabulation'])
        ->name('events.tabulation.view');
    // Business
    Route::get('/business', [BusinessController::class, 'index'])->name('business');

    // Verification
    Route::get('/verification', [\App\Http\Controllers\Negosyo\VerificationController::class, 'index'])->name('verification');
    Route::get('/verification/{id}', [\App\Http\Controllers\Negosyo\VerificationController::class, 'show'])->name('verification.view');
    // Approve/Reject endpoints under the negosyo prefix (final URLs: /negosyo/approve-business, /negosyo/reject-business)
    Route::post('/approve-business', [\App\Http\Controllers\Negosyo\VerificationController::class, 'approve'])->name('negosyo.approve-business');
    Route::post('/reject-business', [\App\Http\Controllers\Negosyo\VerificationController::class, 'reject'])->name('negosyo.reject-business');


    Route::post('/events/{id}/remark', [\App\Http\Controllers\Negosyo\EventController::class, 'setRemark'])->name('events.remark');

    // Google OAuth (Forms)
    Route::get('/forms/oauth/redirect', [GoogleFormsAuthController::class, 'redirect'])->name('forms.oauth.redirect');
    Route::get('/forms/oauth/callback', [GoogleFormsAuthController::class, 'callback'])->name('forms.oauth.callback');

    // Analytics filters
    Route::get('/events/filter', [AnalyticsController::class, 'filterEvents'])->name('events.filter');
    Route::get('/attendees/filter', [AnalyticsController::class, 'filterAttendees'])->name('attendees.filter');
});






/*
|--------------------------------------------------------------------------
| Consumer Routes
|--------------------------------------------------------------------------
*/
Route::get('/home', [HomeController::class, 'index'])->name('consumer.home');
Route::get('/notification', [NotificationController::class, 'index'])->name('consumer.notification');
Route::get('/business', [MarketplaceController::class, 'index'])->name('consumer.marketplace');

Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/consumer/home', [HomeController::class, 'index'])->name('consumer.home');

Route::get('/consumer/profile', [ProfileController::class, 'show'])->name('consumer.profile.own');
Route::get('/consumer/profile/{id}', [ProfileController::class, 'showProfile'])->name('consumer.profile.view');

// media list for a post
Route::get('/consumer/post-images/{id}', function ($id) {
    $post = \App\Models\Post::find($id);
    if (!$post || !$post->media_paths) {
        return response()->json(['media' => []]);
    }
    $rawPaths = json_decode($post->media_paths, true);
    $mediaUrls = [];
    foreach ($rawPaths as $media) {
        $media = str_replace('\\', '/', $media);
        if (file_exists(public_path('storage/' . $media))) {
            $mediaUrls[] = asset('storage/' . $media);
        }
    }
    return response()->json(['media' => $mediaUrls]);
});

/*
|--------------------------------------------------------------------------
| Business Owner (logged-in) Routes
|--------------------------------------------------------------------------
*/
Route::prefix('business')->middleware(['auth.session'])->name('business.')->group(function () {

    
    // Dashboard, Notifications, Marketplace
    Route::get('/home', [BusinessHomeController::class, 'index'])->name('home');
    Route::get('/notification', [BusinessNotificationController::class, 'index'])->name('notification');
    Route::get('/marketplace', [BusinessMarketplaceController::class, 'index'])->name('marketplace');

    // Profile
    Route::get('/profile', [BusinessProfileController::class, 'show'])->name('profile');
    Route::get('/profile/{signup_id}', [BusinessProfileController::class, 'showProfile'])->name('profile.view');

    // Posting
    Route::post('/posts/store', [BusinessPostController::class, 'store'])->name('posts.store');
});

// Main marketplace form (only if no post exists)
Route::get('/business/marketplace', [BusinessMarketplaceController::class, 'index'])->name('business.marketplace');
// Store the business post (only once)
Route::post('/business/marketplace/store', [BusinessMarketplaceController::class, 'store'])->name('business.marketplace.store');
// View the posted business
Route::get('/business/view-post/{id}', [BusinessMarketplaceController::class, 'viewPost'])->name('business.viewpost');
// Edit the posted business
Route::get('/business/edit-post/{id}', [BusinessMarketplaceController::class, 'edit'])->name('business.editpost');

// Service/Product/Menu posting
Route::post('/business/{id}/postservice', [PostingController::class, 'postService'])->name('business.postservice');
Route::post('/business/{id}/postproduct', [PostingController::class, 'postProduct'])->name('business.postproduct');
Route::post('/business/{id}/postmenu', [PostingController::class, 'postMenu'])->name('business.postmenu');
