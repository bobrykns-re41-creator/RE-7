<?php

use App\Http\Controllers\CabinetController;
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
use App\Models\User;
use App\Models\Vinyl;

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
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return view('dashboard', [
                'role' => 'admin',
                'totalVinyls' => Vinyl::count(),
                'managersCount' => User::role('manager')->count(),
                'customersCount' => User::role('customer')->count(),
                'myVinyls' => Vinyl::with('genres')->latest()->take(5)->get(),
            ]);
        }

        if ($user->hasRole('manager')) {
            return view('dashboard', [
                'role' => 'manager',
                'myVinyls' => $user->vinyls()->with('genres')->latest()->get(),
            ]);
        }

        return view('dashboard', [
            'role' => 'customer',
            'totalVinyls' => Vinyl::count(),
        ]);
    })->name('dashboard');

    Route::get(
        '/cabinet',
        [CabinetController::class, 'index']
    )->middleware('auth')->name('cabinet');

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
});

Route::middleware(['auth', 'role:admin'])->group(
    function () {
        Route::get('/users', [
            UserController::class, 'index'
        ])->name('users.index');
        Route::get('/users/{user}/edit', [
            UserController::class, 'edit'
        ])->name('users.edit');
        Route::put('/users/{user}', [
            UserController::class, 'update'
        ])->name('users.update');
        Route::delete('/users/{user}', [
            UserController::class, 'destroy'
        ])->name('users.destroy');
    }
);

// Публічні маршрути каталогу вінілу
Route::get('/vinyls', [VinylController::class, 'index'])->name('vinyls.index');
Route::get('/vinyls/{vinyl}', [VinylController::class, 'show'])->name('vinyls.show');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');

require __DIR__ . '/auth.php';
