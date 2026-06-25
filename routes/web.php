<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BioController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HeroPhotoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MiscellanyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------------------
// Core (public)
// ---------------------------------------------------------------------------
Route::get('/', [HomeController::class, 'home'])->name('core.home');
Route::get('/biography', [HomeController::class, 'biografia'])->name('core.biografia');

// ---------------------------------------------------------------------------
// Auth
// ---------------------------------------------------------------------------
Route::match(['get', 'post'], '/login', [AuthController::class, 'login'])->name('user_profile.login');
Route::match(['get', 'post'], '/register_user', [AuthController::class, 'register'])->name('user_profile.register_user');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('user_profile.logout');

// ---------------------------------------------------------------------------
// Gallery — specific routes BEFORE the /gallery/{slug} catch-all
// ---------------------------------------------------------------------------
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.gallery_list');
Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/gallery/add', [GalleryController::class, 'create'])->name('gallery.add_image');
    Route::get('/gallery/my-gallery', [GalleryController::class, 'mine'])->name('gallery.my_gallery');
    Route::match(['get', 'post'], '/gallerycategories', [GalleryController::class, 'manageCategories'])->name('gallery.manage_gallery_categories');
    Route::match(['get', 'post'], '/gallerycategories/edit/{category_id}', [GalleryController::class, 'editCategory'])->name('gallery.edit_gallery_category');
    Route::match(['get', 'post'], '/gallerycategories/delete/{category_id}', [GalleryController::class, 'deleteCategory'])->name('gallery.delete_gallery_category');
    Route::post('/gallery/reorder', [GalleryController::class, 'reorder'])->name('gallery.reorder_gallery');
    Route::match(['get', 'post'], '/gallery/edit/{pk}', [GalleryController::class, 'editOrUpdate'])->name('gallery.edit_image');
    Route::match(['get', 'post'], '/gallery/delete/{pk}', [GalleryController::class, 'destroy'])->name('gallery.delete_image');
    Route::match(['get', 'post'], '/gallery/toggle/{pk}', [GalleryController::class, 'toggleVisibility'])->name('gallery.toggle_visibility');
});
Route::get('/gallery/category/{slug}', [GalleryController::class, 'category'])->name('gallery.category_gallery');
Route::get('/gallery/{slug}', [GalleryController::class, 'show'])->name('gallery.image_details');

// ---------------------------------------------------------------------------
// Hero photos (admin)
// ---------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/herophotos', [HeroPhotoController::class, 'manage'])->name('herophotos.manage');
    Route::match(['get', 'post'], '/herophotos/toggle/{pk}', [HeroPhotoController::class, 'toggle'])->name('herophotos.toggle_photo');
    Route::match(['get', 'post'], '/herophotos/delete/{pk}', [HeroPhotoController::class, 'destroy'])->name('herophotos.delete_photo');
});

// ---------------------------------------------------------------------------
// Profile / site config / bio / exhibitions
// ---------------------------------------------------------------------------
Route::get('/exhibitions', [ExhibitionController::class, 'calendar'])->name('user_profile.exhibitions');

Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/profile', [ProfileController::class, 'profile'])->name('user_profile.profile');
    Route::post('/change_profile_picture', [ProfileController::class, 'changeProfilePicture'])->name('user_profile.change_profile_picture');
    Route::match(['get', 'post'], '/configuration', [ProfileController::class, 'siteConfig'])->name('user_profile.site_config');
    Route::post('/site-settings', [ProfileController::class, 'updateSiteSettings'])->name('user_profile.update_site_settings');

    Route::get('/biography/my-biography', [BioController::class, 'manage'])->name('user_profile.bio_manage');
    Route::post('/biografia/guardar', [BioController::class, 'update'])->name('user_profile.update_bio');
    Route::post('/biografia/foto/add', [BioController::class, 'addPhoto'])->name('user_profile.add_bio_photo');
    Route::match(['get', 'post'], '/biografia/foto/delete/{pk}', [BioController::class, 'deletePhoto'])->name('user_profile.delete_bio_photo');

    Route::match(['get', 'post'], '/exhibitions/my-exhibitions', [ExhibitionController::class, 'manage'])->name('user_profile.exhibitions_manage');
    Route::post('/exhibitions/hero', [ExhibitionController::class, 'updateHero'])->name('user_profile.update_exhibitions_hero');
    Route::match(['get', 'post'], '/exhibiciones/editar/{pk}', [ExhibitionController::class, 'edit'])->name('user_profile.edit_exhibition');
    Route::match(['get', 'post'], '/exhibiciones/eliminar/{pk}', [ExhibitionController::class, 'destroy'])->name('user_profile.delete_exhibition');
});

// ---------------------------------------------------------------------------
// Miscellany (prefix /miscellany) — specific routes BEFORE /{slug}
// ---------------------------------------------------------------------------
Route::prefix('miscellany')->group(function () {
    Route::get('/', [MiscellanyController::class, 'index'])->name('miscellany.miscellany_list');
    Route::middleware('auth')->group(function () {
        Route::match(['get', 'post'], '/add', [MiscellanyController::class, 'create'])->name('miscellany.add_miscellany');
        Route::get('/my-miscellany', [MiscellanyController::class, 'mine'])->name('miscellany.my_miscellany');
        Route::post('/reorder', [MiscellanyController::class, 'reorder'])->name('miscellany.reorder_miscellany');
        Route::match(['get', 'post'], '/miscellanycategories', [MiscellanyController::class, 'manageCategories'])->name('miscellany.manage_miscellany_categories');
        Route::match(['get', 'post'], '/miscellanycategories/delete/{category_id}', [MiscellanyController::class, 'deleteCategory'])->name('miscellany.delete_miscellany_category');
        Route::match(['get', 'post'], '/miscellanycategories/edit/{category_id}', [MiscellanyController::class, 'editCategory'])->name('miscellany.edit_miscellany_category');
        Route::match(['get', 'post'], '/update_miscellany/{slug}', [MiscellanyController::class, 'editOrUpdate'])->name('miscellany.update_miscellany');
    });
    Route::get('/category/{slug}', [MiscellanyController::class, 'category'])->name('miscellany.category_miscellany');
    Route::get('/{slug}', [MiscellanyController::class, 'show'])->name('miscellany.miscellany_details');
});

// ---------------------------------------------------------------------------
// Products (prefix /products) — specific routes BEFORE /{slug}
// ---------------------------------------------------------------------------
Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('products.product_list');
    Route::middleware('auth')->group(function () {
        Route::match(['get', 'post'], '/add', [ProductController::class, 'create'])->name('products.add_product');
        Route::get('/my-products', [ProductController::class, 'mine'])->name('products.my_products');
        Route::post('/reorder', [ProductController::class, 'reorder'])->name('products.reorder_products');
        Route::post('/hero', [ProductController::class, 'updateHero'])->name('products.update_products_hero');
        Route::match(['get', 'post'], '/update/{slug}', [ProductController::class, 'editOrUpdate'])->name('products.update_product');
    });
    Route::get('/{slug}', [ProductController::class, 'show'])->name('products.product_details');
});

// Public profile page (kept last so it doesn't shadow the named routes above).
Route::get('/user/{username}', [ProfileController::class, 'viewUserInformation'])->name('user_profile.view_user_information');
