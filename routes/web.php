<?php

use App\Http\Controllers\Admin\AgentApprovalController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PropertyBrowseContoller;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\BookingController;

Route::get('/', function () {
    return view('welcome');
});

// Guest routes (login/register)
Route::middleware(['guest'])->controller(AuthController::class)->group(function () {
    Route::get('auth/login', 'showLogin')->name('show.login');
     // Add this line - same route, different name
    Route::get('auth/register', 'showRegister')->name('show.register');
    Route::post('auth/register', 'register')->name('register');
    Route::post('auth/login', 'login')->name('Login');
});

// Logout (auth required)
Route::post('auth/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Authenticated user routes
Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/agent', [AgentController::class, 'index'])->name('agent.index');
    Route::get('/browseproperties', [PropertyBrowseContoller::class, 'index'])->name('properties.index');
    Route::get('/owner', [OwnerController::class, 'index'])->name('owner.index');
    Route::post('/select-role', [DashboardController::class, 'selectRole'])->name('select.role');
});

// Agent registration
Route::middleware(['auth'])->group(function(){
    Route::post('/agent/register', [AgentController::class, 'store'])->name('agent.store');
    Route::get('/agent/register', [AgentController::class, 'showRegisterForm'])->name('agent.register');
});

// Owner routes
Route::middleware(['auth'])->group(function(){
    Route::get('/owner', [OwnerController::class, 'index'])->name('owner.index');
    Route::post('/owner/register', [OwnerController::class, 'store'])->name('owner.store');
    Route::get('/owner/register', [OwnerController::class, 'showRegisterForm'])->name('owner.register');
    Route::post('/owner/properties', [OwnerController::class, 'storeProperty'])->name('owner.store.property');
});

// Property routes
Route::middleware('auth')->group(function () {
    Route::get('/properties/create', [PropertyController::class, 'create'])
        ->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])
        ->name('properties.store');
    Route::put('/properties/{property}/edit', [PropertyController::class, 'edit'])
        ->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])
        ->name('properties.update');
});

// Public property browsing
Route::get('browseproperties', [PropertyBrowseContoller::class, 'index'])
    ->name('properties.index');
Route::get('properties/{property}', [PropertyBrowseContoller::class, 'show'])
    ->name('properties.show');

// Inquiries
Route::middleware(['auth'])->group(function () {
    Route::post('inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
});

// ========================================
// ADMIN ROUTES - ALL TOGETHER IN ONE GROUP
// ========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // Admin Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');
    
    // Agent Approvals
    Route::get('/agents', [AgentApprovalController::class, 'index'])
        ->name('admin.agents');
    Route::post('/agents/{agent}/approve', [AgentApprovalController::class, 'approve'])
        ->name('admin.agents.approve');
    Route::post('/agents/{agent}/reject', [AgentApprovalController::class, 'reject'])
        ->name('admin.agents.reject');
     
    
    // Owner Approvals
    Route::post('/approve/{user}', [AdminController::class, 'approveOwner'])
        ->name('admin.approve');
    
    // Property Approvals
    Route::get('/pending-properties', [AdminController::class, 'pendingProperties'])
        ->name('admin.pending-properties');
    Route::post('/pending-properties/{property}/approve', [AdminController::class, 'approveProperty'])
        ->name('admin.property.approve');
    Route::post('/pending-properties/{property}/reject', [AdminController::class, 'rejectProperty'])
        ->name('admin.property.reject');
});

// Profile Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});



// Group routes that require authentication
Route::middleware(['auth'])->group(function () {

    // Tenant creates a booking
    Route::post('/bookings', [BookingController::class, 'store'])
        ->name('bookings.store');

    // Owner approves a booking
    Route::post('/bookings/{id}/approve', [BookingController::class, 'approve'])
        ->name('bookings.approve');

    // Owner rejects a booking
    Route::post('/bookings/{id}/reject', [BookingController::class, 'reject'])
        ->name('bookings.reject');
});


use App\Http\Controllers\VisitController;
// VISIT ROUTES - Replace your existing visit routes with these
Route::middleware(['auth'])->group(function () {

    // Buyer schedules a visit from property.index page
    Route::post('/visits', [VisitController::class, 'store'])
        ->name('visits.store');
    
    // Buyer views their own visit requests (My Visits page)
    Route::get('/my-visits', [VisitController::class, 'myVisits'])
        ->name('visits.myVisits');
    
    // Buyer cancels their own visit request
    Route::post('/visits/{visit}/cancel', [VisitController::class, 'cancel'])
        ->name('visits.cancel');

    
    // Owner views ALL visit requests for ALL their properties (Dashboard)
    Route::get('/visits', [VisitController::class, 'index'])
        ->name('visits.index');
    
    // Owner views visits for a SPECIFIC property (Your original route)
    Route::get('/properties/{property}/visits', [VisitController::class, 'show'])
        ->name('visits.show');
    
    // Owner updates visit status (CONFIRMED / CANCELLED)
    Route::post('/visits/{visit}/status/{status}', [VisitController::class, 'updateStatus'])
        ->name('visits.updateStatus');
});

// Admin Routes (add to your routes/web.php)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [App\Http\Controllers\UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/reset-password', [App\Http\Controllers\UserManagementController::class, 'resetPassword'])->name('users.reset-password');
    Route::delete('/users/{user}', [App\Http\Controllers\UserManagementController::class, 'destroy'])->name('users.delete');
    Route::post('/users/reset-all', [App\Http\Controllers\UserManagementController::class, 'resetAllPasswords'])->name('users.reset-all');
});