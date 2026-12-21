<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Middleware\EnsureUserIsOwner;
use App\Models\Message;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Public portfolio
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('contact', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn () => Inertia::render('Dashboard', [
        'stats' => [
            'projects' => Project::count(),
            'messages' => Message::count(),
            'unread' => Message::whereNull('read_at')->count(),
        ],
        'latestProjects' => Project::latest()->take(3)->get(['id', 'title', 'category', 'updated_at']),
    ]))->name('dashboard');

    // Owner-only management
    Route::middleware(EnsureUserIsOwner::class)->group(function () {
        Route::resource('projects', ProjectController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        Route::get('inbox', [MessageController::class, 'index'])->name('inbox.index');
        Route::patch('inbox/{message}/read', [MessageController::class, 'markAsRead'])->name('inbox.read');
    });
});

require __DIR__.'/settings.php';
