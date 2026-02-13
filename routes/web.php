<?php

declare(strict_types=1);

use App\Http\Controllers\Api\SearchController as ApiSearchController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ExpertController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\NutrientController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProtocolController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TermsController;
use Illuminate\Support\Facades\Route;

// API routes
Route::get('/api/search/products', [ApiSearchController::class, 'products'])->name('api.search.products');

// Guest routes
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/auth/send-code', [AuthController::class, 'sendCode'])->name('auth.send-code');
    Route::post('/auth/verify', [AuthController::class, 'verifyCode'])->name('auth.verify');
});

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/terms', [TermsController::class, 'index'])->name('terms');
Route::get('/privacy', [PrivacyController::class, 'index'])->name('privacy');
Route::get('/help', [HelpController::class, 'index'])->name('help');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/nutrients', [NutrientController::class, 'index'])->name('nutrients.index');
Route::get('/nutrients/{slug}', [NutrientController::class, 'show'])->name('nutrients.show');
Route::get('/protocols', [ProtocolController::class, 'index'])->name('protocols.index');
Route::get('/protocols/{id}', [ProtocolController::class, 'show'])->name('protocols.show');
Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
Route::get('/experts/{id}', [ExpertController::class, 'show'])->name('experts.show');

// Chat (available for all, but history saved only for authenticated)
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');
Route::delete('/chat', [ChatController::class, 'clear'])->middleware('auth')->name('chat.clear');

// Feed (available for all, but posting requires auth)
Route::get('/feed', [FeedController::class, 'index'])->name('feed.index');

// User profiles (available for all)
Route::get('/users/{userId}', [ProfileController::class, 'showUser'])->name('users.show');

// My Plan and Favorites (available for all, guests use session)
// Важно: конкретные пути (/favorites/clear, /favorites/bulk) до параметризованных ({productId})
Route::get('/my-plan', [FavoriteController::class, 'index'])->name('my-plan.index');
Route::post('/favorites/clear', [FavoriteController::class, 'clearAll'])->name('favorites.clear');
Route::post('/favorites/bulk', [FavoriteController::class, 'addBulk'])->name('favorites.bulk');
Route::post('/favorites/{productId}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
Route::post('/favorites/{favoriteId}/complete', [FavoriteController::class, 'toggleComplete'])->name('favorites.complete');
Route::post('/water-intake', [FavoriteController::class, 'addWater'])->name('water.add');
Route::post('/favorites/{productId}/reorder', [FavoriteController::class, 'reorder'])->name('favorites.reorder');

// Onboarding routes (auth required, but no profile check)
Route::middleware('auth')->group(function (): void {
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding/complete', [OnboardingController::class, 'complete'])->name('onboarding.complete');
});

// Authenticated routes
Route::middleware(['auth', \App\Http\Middleware\CheckProfileCompletion::class])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
    
    // Feed posting and comments
    Route::post('/feed/posts', [FeedController::class, 'store'])->name('feed.posts.store');
    Route::post('/feed/posts/{postId}/comments', [FeedController::class, 'addComment'])->name('feed.comments.store');
    Route::post('/feed/posts/{postId}/like', [FeedController::class, 'toggleLike'])->name('feed.posts.like');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications', [NotificationController::class, 'destroyAll'])->name('notifications.destroy-all');
    
    // Reviews
    Route::post('/products/{productId}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{reviewId}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// User Protocols - Show (public)
Route::get('/user-protocols/{userProtocol}', [\App\Http\Controllers\UserProtocolController::class, 'show'])->name('user-protocols.show');

// Protocol Reviews (auth required)
Route::middleware('auth')->group(function (): void {
    Route::post('/user-protocols/{userProtocol}/reviews', [\App\Http\Controllers\ProtocolReviewController::class, 'store'])->name('protocol-reviews.store');
    Route::delete('/protocol-reviews/{protocolReview}', [\App\Http\Controllers\ProtocolReviewController::class, 'destroy'])->name('protocol-reviews.destroy');
});

// User Protocols (only for nutritionists)
Route::middleware(['auth', \App\Http\Middleware\CheckProfileCompletion::class, 'role:nutritionist,admin'])->group(function (): void {
    Route::resource('user-protocols', \App\Http\Controllers\UserProtocolController::class)->except(['show'])->names([
        'index' => 'user-protocols.index',
        'create' => 'user-protocols.create',
        'store' => 'user-protocols.store',
        'edit' => 'user-protocols.edit',
        'update' => 'user-protocols.update',
        'destroy' => 'user-protocols.destroy',
    ]);
});

// API routes (JSON responses)
Route::prefix('api')->group(function (): void {
    // Search (public)
    Route::get('/search/products', [SearchController::class, 'products']);
    
    // Notifications (auth required)
    Route::middleware(['auth', \App\Http\Middleware\CheckProfileCompletion::class])->group(function (): void {
        Route::get('/notifications/recent', [NotificationController::class, 'recent']);
    });
});

// Admin Auth routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [\App\Http\Controllers\Admin\AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Admin\AdminAuthController::class, 'login']);
});

// Admin routes (auth + role check, skip profile completion)
Route::middleware(['auth', 'role:admin,manager'])->prefix('admin')->name('admin.')->group(function (): void {
    // Dashboard
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Users
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    
    // Products
    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    
    // Categories
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    
    // Nutrients
    Route::resource('nutrients', \App\Http\Controllers\Admin\NutrientController::class);
    
    // Protocols
    Route::resource('protocols', \App\Http\Controllers\Admin\ProtocolController::class);
    
    // Banners
    Route::resource('banners', \App\Http\Controllers\Admin\BannerController::class);
    
    // Logout
    Route::post('/logout', [\App\Http\Controllers\Admin\AdminAuthController::class, 'logout'])->name('logout');
});

