<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ConceptController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LearnReferenceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// site map routes
Route::get('/sitemap.xml', [SitemapController::class, 'index']);
// ============================
// Public Pages
// ============================
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/privacy', 'privacy')->name('privacy');
    Route::get('/terms', 'terms')->name('terms');
});

// ============================
// Contact
// ============================
Route::controller(ContactController::class)->group(function () {
    Route::get('/contact', 'index')->name('contact');

    Route::post('/contact', 'send')
        ->middleware('throttle:5,1')  // five messages at minute
        ->name('contact.send');
});


/**
 * Blog Routes
 * Handles the display of blog posts for public viewing.
 */
Route::prefix('/blog')
    ->controller(BlogController::class)
    ->name('blog.') // <-- هنا قبل group، ولاحظ النقطة في الآخر
    ->group(function () {
        Route::get('/', 'index')->name('main');      // الاسم النهائي: blog.main
        Route::get('/{post}', 'show')->name('show');  // الاسم النهائي: blog.show
    });

/**
 * Documentation Routes
 * Handles the display of technology documentation references.
 */
Route::prefix('/docs')->controller(LearnReferenceController::class)->group(function () {
    Route::get('/concepts/{concept:id}', 'concept')->name('docs.concepts.show');
    Route::get('/{technology}/{concept?}', 'show')->name('docs.show');
});

// dashboard & Authenticated Routes control panel of app - only for logged in users
// ============================
// Dashboard (Authenticated)
// ============================
Route::middleware(['auth', 'verified', 'role:super-admin|writer'])->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
});

/**
 * Post Management Routes
 * Handles CRUD operations for blog posts.
 * specific for Admin or authorized users
 */
Route::prefix('posts')->controller(PostController::class)->middleware(['auth', 'verified'])
    ->group(function () {

        Route::middleware(['role:super-admin|writer'])->group(function () {
            Route::get('/', 'index')->name('posts.index');
            Route::get('/create', 'create')->name('post.create');
            Route::post('/store', 'store')->name('post.store');
            Route::get('/show/{post}', 'show')->name('post.show');
            Route::get('/edit/{post}', 'edit')->name('post.edit');
            Route::post('/update/{post}', 'update')->name('post.update');
            Route::delete('/delete/{post}', 'destroy')->name('post.destroy');
        });

        Route::middleware(['role:super-admin'])->group(function () {
            Route::post('/publish/{post}', 'publish')->name('post.publish');
            Route::post('/unpublish/{post}', 'unpublish')->name('post.unpublish');
        });
    });

/**
 * Technology Management Routes
 * Handles CRUD operations for Technologies.
 */
Route::prefix('technology')->controller(TechnologyController::class)
    ->middleware(['auth', 'verified', 'role:super-admin'])
    ->group(function () {
        Route::get('/', 'index')->name('technology.index');
        Route::get('/create', 'create')->name('technology.create');
        Route::post('/store', 'store')->name('technology.store');
        Route::get('/show/{technology}', 'show')->name('technology.show');
        Route::get('/edit/{technology}', 'edit')->name('technology.edit');
        Route::post('/update/{technology}', 'update')->name('technology.update');
        Route::delete('/delete/{technology}', 'destroy')->name('technology.destroy');
        Route::post('/publish/{technology}', 'publish')->name('technology.publish');
        Route::post('/unpublish/{technology}', 'unpublish')->name('technology.unpublish');
    });

/**
 * Section Management Routes
 * Handles CRUD operations for Sections within a Technology.
 */
Route::prefix('section')->controller(SectionController::class)->middleware(['auth', 'verified', 'role:super-admin'])->group(function () {
    Route::get('/create/{technology}', 'create')->name('section.create');
    Route::post('/store/{technology}', 'store')->name('section.store');
    Route::get('/show/{section}', 'show')->name('section.show');
    Route::get('/edit/{section}', 'edit')->name('section.edit');
    Route::post('/update/{section}', 'update')->name('section.update');
    Route::delete('/delete/{section}', 'destroy')->name('section.destroy');
});
/**
 * Concept Management Routes
 * Handles CRUD operations for Concepts within a Section.
 */
Route::prefix('concept')->controller(ConceptController::class)->middleware(['auth', 'verified', 'role:super-admin'])->group(function () {
    Route::get('/create/{section}', 'create')->name('concept.create');
    Route::post('/store/{section}', 'store')->name('concept.store');
    Route::get('/show/{concept}', 'show')->name('concept.show');
    Route::get('/edit/{concept}', 'edit')->name('concept.edit');
    Route::post('/update/{concept}', 'update')->name('concept.update');
    Route::delete('/delete/{concept}', 'destroy')->name('concept.destroy');
});

/**
 * User Management Routes
 * Handles CRUD operations for Users.
 * Accessible only by super-admin.
 */
Route::prefix('user')
    ->controller(UserController::class)
    ->middleware(['auth', 'verified', 'role:super-admin', 'throttle:30,1'])
    ->group(function () {
        Route::get('/', 'index')->name('users.index');
        Route::get('/create', 'create')->name('user.create');
        Route::post('/store', 'store')->name('user.store');
        Route::get('/{user}/edit', 'edit')->name('user.edit');
        Route::post('/{user}/update', 'update')->name('user.update');
        Route::delete('/{user}/delete', 'destroy')->name('user.destroy');
    });

/**
 * Role Management Routes
 * Handles CRUD operations for Roles.
 * Accessible only by super-admin.
 */
Route::prefix('role')->controller(RoleController::class)->middleware(['auth', 'verified', 'role:super-admin'])->group(function () {
    Route::get('/create', 'create')->name('role.create');
    Route::post('/store', 'store')->name('role.store');
    Route::get('/edit/{role}', 'edit')->name('role.edit');
    Route::post('/update/{role}', 'update')->name('role.update');
    Route::delete('/delete/{role}', 'destroy')->name('role.destroy');
});

// Route::resource('permission', RoleController::class)->middleware(['auth', 'verified', 'role:super-admin']);
/**
 * Permission Management Routes
 * Handles CRUD operations for Permissions.
 * Accessible only by super-admin.
 */
Route::prefix('permission')->controller(PermissionController::class)->middleware(['auth', 'verified', 'role:super-admin'])->group(function () {
    Route::get('/create', 'create')->name('permission.create');
    Route::post('/store', 'store')->name('permission.store');
    Route::get('/edit/{permission}', 'edit')->name('permission.edit');
    Route::post('/update/{permission}', 'update')->name('permission.update');
    Route::delete('/delete/{permission}', 'destroy')->name('permission.destroy');
});

require __DIR__.'/auth.php';
