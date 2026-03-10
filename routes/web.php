<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CatererController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ChatController;
use App\Models\CatererProfile;
use App\Http\Controllers\ViewCatererController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function (Request $request) {
    $query = CatererProfile::where('status', 'verified');
    if ($request->filled('specialty')) $query->where('specialty', 'LIKE', '%' . $request->specialty . '%');
    if ($request->filled('location')) $query->where('location', 'LIKE', '%' . $request->location . '%');
    
    $caterers = $query->get();
    return view('index', compact('caterers'));
})->name('marketplace');

// CONSOLIDATED: Single caterer details route
Route::get('/caterers', [ViewCatererController::class, 'index'])->name('caterers.index');
Route::get('/caterer/{id}', [ViewCatererController::class, 'show'])->name('caterer.details');

Route::get('/api/check-availability', [BookingController::class, 'apiCheckAvailability']);

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Routes (Authenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    
    // Global User Actions
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/book-caterer', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');    
    // Notification Management
    Route::get('/notifications/read-all', function() {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');

    /* Shared Booking & Chat Routes 
       Accessible by both Customer and Caterer via the show method authorization logic
    */
    Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{id}', [BookingController::class, 'update'])->name('bookings.update');
    Route::post('/bookings/{id}/chat', [ChatController::class, 'store'])->name('chat.store');

    /* Caterer Application Flow 
    */
    Route::get('/become-caterer', function () { return view('become-caterer'); })->name('caterer.apply');
    Route::post('/become-caterer', [CatererController::class, 'store']);

    /* Admin-Only Routes 
    */
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/verifications', [CatererController::class, 'pendingList'])->name('admin.verifications');
        Route::post('/admin/approve-caterer/{id}', [CatererController::class, 'approve'])->name('admin.approve');
        Route::patch('/admin/users/{user}', [DashboardController::class, 'updateUser'])->name('admin.users.update');
    });

    /* Caterer-Only Routes 
    */
    
    Route::middleware(['role:caterer'])->group(function () {
        Route::get('/caterer/profile/edit', [CatererController::class, 'edit'])->name('caterer.edit');
        Route::put('/caterer/profile/update', [CatererController::class, 'update'])->name('caterer.update');
        Route::get('/api/caterer/calendar-events', [BookingController::class, 'getCalendarEvents'])->name('api.caterer.calendar');
    });
});