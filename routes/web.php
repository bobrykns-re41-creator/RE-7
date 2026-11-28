<?php

use App\Http\Controllers\FilterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\VinylController;
use App\Http\Middleware\TrackVisit;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get(
    '/say/{message?}',
    [SiteController::class, 'say']
)->name('site.say');

Route::get(
    '/entry',
    [SiteController::class, 'entry']
)->name('entry.form');

Route::post(
    '/entry',
    [SiteController::class, 'entryStore']
)->name('entry.store');

Route::view(
    '/about',
    'site.about'
)->name('site.about');

Route::get(
    '/contact',
    [SiteController::class, 'contact']
)->name('contact.form');

Route::post('/contact',
    [SiteController::class, 'contactSubmit']
)->name('contact.store');

Route::resource(
    'country',
    CountryController::class
);

Route::get('/stats',[StatsController::class, 'pages'])
    ->name('stats.pages');

Route::get(
    '/stats/detail',
    [StatsController::class, 'detail']
)->name('stats.detail');

Route::get('/stats/popular', [StatsController::class, 'popularVinyls'])->name('stats.popular');

// Захищені маршрути
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $myVinyls = auth()->user()
            ->vinyls()
            ->with('genres')
            ->latest()
            ->get();

        return view('dashboard', compact('myVinyls'));
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Керування каталогом вінілу
    Route::resource('vinyls', VinylController::class)->except(['index', 'show']);

    Route::get('/blog/admin', [BlogController::class, 'admin'])->name('blog.admin');
    Route::get('/blog/{blog}/tags', [BlogController::class, 'tags'])->name('blog.tags');
    Route::post('/blog/{blog}/tags', [BlogController::class, 'tagsStore'])->name('blog.tags.store');
    Route::resource('blog', BlogController::class)->except(['index', 'show']);

    Route::resource('filters', FilterController::class)->except(['show']);

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});

// Публічні маршрути каталогу вінілу
Route::get('/vinyls', [VinylController::class, 'index'])->name('vinyls.index');
Route::get('/vinyls/{vinyl}', [VinylController::class, 'show'])->name('vinyls.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');

require __DIR__ . '/auth.php';
