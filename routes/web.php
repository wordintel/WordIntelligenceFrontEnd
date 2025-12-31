<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Listings\ListingIndex;
use App\Livewire\Listings\ListingShow;
use App\Livewire\Listings\ListingForm;
use App\Livewire\User\MyListings;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
// Add this after your existing blog routes
use App\Http\Controllers\SubscribeController;

Route::get('/api/search', [BlogController::class, 'apiSearch']);
// Newsletter subscription

Route::get("/about", [BlogController::class, "about"])->name("about");
Route::get("/contact", [BlogController::class, "contact"])->name("contact");

Route::post('/subscribe', [SubscribeController::class, 'subscribe'])->name('subscribe');
Route::post('/unsubscribe', [SubscribeController::class, 'unsubscribe'])->name('unsubscribe');

Route::get('/logout', function(){
    auth()->logout();
    return redirect()->route('blog.index');
})->name('logout');

// Blog Routes
Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/post/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/search', [BlogController::class, 'search'])->name('blog.search');
Route::get('/category/{slug}', [BlogController::class, 'category'])->name('blog.category');

// Admin Routes
Route::middleware(['auth' , 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // Posts
    Route::get('/posts', [AdminController::class, 'posts'])->name('posts');
    Route::get('/posts/create', [AdminController::class, 'createPost'])->name('posts.create');
    Route::post('/posts', [AdminController::class, 'storePost'])->name('posts.store');
    Route::get('/posts/{id}/edit', [AdminController::class, 'editPost'])->name('posts.edit');
    Route::put('/posts/{id}', [AdminController::class, 'updatePost'])->name('posts.update');
    Route::delete('/posts/{id}', [AdminController::class, 'deletePost'])->name('posts.delete');

    // Categories
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('categories.delete');

    // Users
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Comments
    Route::get('/comments', [AdminController::class, 'comments'])->name('comments');
    Route::delete('/comments/{id}', [AdminController::class, 'deleteComment'])->name('comments.delete');
});

Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');


require __DIR__.'/auth.php';
