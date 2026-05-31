<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\AiServiceController;
use App\Http\Controllers\EmailTestController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Cases
    Route::resource('cases', CaseController::class);
    
    // AI Services
    Route::post('/ai/summarize', [AiServiceController::class, 'summarizeDocument'])->name('ai.summarize');
    Route::post('/ai/precedents', [AiServiceController::class, 'findPrecedents'])->name('ai.precedents');
    Route::post('/ai/research', [AiServiceController::class, 'legalResearch'])->name('ai.research');
    Route::post('/ai/analyze-contract', [AiServiceController::class, 'analyzeContract'])->name('ai.analyze-contract');
    Route::post('/ai/predict-outcome', [AiServiceController::class, 'predictOutcome'])->name('ai.predict-outcome');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('courts', \App\Http\Controllers\Admin\CourtController::class);
    Route::resource('subscriptions', \App\Http\Controllers\Admin\SubscriptionController::class);
    Route::resource('payments', \App\Http\Controllers\Admin\PaymentController::class)->only(['index', 'show']);
});

// Email Test Routes (Remove in production)
Route::middleware(['auth'])->prefix('email-test')->name('email-test.')->group(function () {
    Route::get('/', [EmailTestController::class, 'index'])->name('index');
    Route::post('/send', [EmailTestController::class, 'sendTestEmail'])->name('send');
});

require __DIR__.'/auth.php';
