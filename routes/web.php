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
use App\Http\Controllers\VisitController;

// ============================================
// WELCOME PAGE
// ============================================
Route::get('/', function () {
    return view('welcome');
});

// ============================================
// GUEST ROUTES (Login/Register)
// ============================================
Route::middleware(['guest'])->controller(AuthController::class)->group(function () {
    Route::get('auth/login', 'showLogin')->name('show.login');
    Route::get('auth/register', 'showRegister')->name('show.register');
    Route::post('auth/register', 'register')->name('register');
    Route::post('auth/login', 'login')->name('Login');
});

// ============================================
// LOGOUT (Auth Required)
// ============================================
Route::post('auth/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ============================================
// AUTHENTICATED USER ROUTES
// ============================================
Route::middleware(['auth'])->group(function(){
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/select-role', [DashboardController::class, 'selectRole'])->name('select.role');
});

// ============================================
// PROFILE ROUTES
// ============================================
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// ============================================
// AGENT ROUTES
// ============================================
Route::middleware(['auth'])->group(function(){
    Route::get('/agent', [AgentController::class, 'index'])->name('agent.index');
    Route::get('/agent/register', [AgentController::class, 'showRegisterForm'])->name('agent.register');
    Route::post('/agent/register', [AgentController::class, 'store'])->name('agent.store');
});

// ============================================
// OWNER ROUTES
// ============================================
Route::middleware(['auth'])->group(function(){
    Route::get('/owner', [OwnerController::class, 'index'])->name('owner.index');
    Route::get('/owner/register', [OwnerController::class, 'showRegisterForm'])->name('owner.register');
    Route::post('/owner/register', [OwnerController::class, 'store'])->name('owner.store');
    Route::post('/owner/properties', [OwnerController::class, 'storeProperty'])->name('owner.store.property');
});

// ============================================
// PROPERTY ROUTES (Authenticated)
// ============================================
Route::middleware('auth')->group(function () {
    Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
});

// ============================================
// PUBLIC PROPERTY BROWSING
// ============================================
Route::get('browseproperties', [PropertyBrowseContoller::class, 'index'])->name('properties.index');
Route::get('properties/{property}', [PropertyBrowseContoller::class, 'show'])->name('properties.show');

// ============================================
// INQUIRY ROUTES
// ============================================
Route::middleware(['auth'])->group(function () {
    Route::post('inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
});

// ============================================
// BOOKING ROUTES
// ============================================
Route::middleware(['auth'])->group(function () {
    // Tenant creates a booking
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    
    // Owner approves/rejects a booking
    Route::post('/bookings/{id}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{id}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
});

// ============================================
// VISIT ROUTES
// ============================================
Route::middleware(['auth'])->group(function () {
    // Buyer schedules a visit from property.index page
    Route::post('/visits', [VisitController::class, 'store'])->name('visits.store');
    
    // Buyer views their own visit requests 
    Route::get('/my-visits', [VisitController::class, 'myVisits'])->name('visits.myVisits');
    
    // Buyer cancels their own visit request
    Route::post('/visits/{visit}/cancel', [VisitController::class, 'cancel'])->name('visits.cancel');
    
    // Owner views ALL visit requests
    Route::get('/visits', [VisitController::class, 'index'])->name('visits.index');
    
    // Owner views visits for a SPECIFIC property
    Route::get('/properties/{property}/visits', [VisitController::class, 'show'])->name('visits.show');
    
    // Owner updates visit status 
    Route::post('/visits/{visit}/status/{status}', [VisitController::class, 'updateStatus'])->name('visits.updateStatus');
});

// ============================================
// ADMIN ROUTES
// ============================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Agent Management
    Route::get('/agents', [AgentApprovalController::class, 'index'])->name('agents');
    Route::post('/agents/{agent}/approve', [AgentApprovalController::class, 'approve'])->name('agents.approve');
    Route::post('/agents/{agent}/reject', [AgentApprovalController::class, 'reject'])->name('agents.reject');
    
    // Owner Approvals
    Route::post('/approve/{user}', [AdminController::class, 'approveOwner'])->name('approve');
    
    // Property Management
    Route::get('/pending-properties', [AdminController::class, 'pendingProperties'])->name('pending-properties');
    Route::post('/pending-properties/{property}/approve', [AdminController::class, 'approveProperty'])->name('property.approve');
    Route::post('/pending-properties/{property}/reject', [AdminController::class, 'rejectProperty'])->name('property.reject');
    
    // User Management
    Route::get('/users', [App\Http\Controllers\UserManagementController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/reset-password', [App\Http\Controllers\UserManagementController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('/users/reset-all', [App\Http\Controllers\UserManagementController::class, 'resetAllPasswords'])->name('users.reset-all');
    Route::post('/users/{user}/block', [AdminController::class, 'blockUser'])->name('users.block');
    Route::post('/users/{user}/unblock', [AdminController::class, 'unblockUser'])->name('users.unblock');
    Route::delete('/users/{user}', [App\Http\Controllers\UserManagementController::class, 'destroy'])->name('users.delete');
});

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->middleware('guest')
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->middleware('guest')
    ->name('password.update');


use App\Http\Controllers\Auth\GoogleController;

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle']);
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
