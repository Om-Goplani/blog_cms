<?php

use App\Http\Controllers\BlogsController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\TagsController;
use App\Http\Controllers\UserController;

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

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::get('/categories/{category}/blogs',[FrontendController::class, 'category'])->name('frontend.category');
Route::get('/tags/{tag}/blogs',[FrontendController::class, 'tag'])->name('frontend.tag');
Route::get('/blogs/{blog}',[FrontendController::class, 'show'])->name('frontend.blogs.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('/admin')->name('admin.')->group(function() {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');



        Route::resource('categories', CategoriesController::class)->except(['show']);
        Route::resource('tags', TagsController::class)->except(['show']);

        Route::get('/users/index', [UserController::class,'index'])->name('users.index');
        Route::put('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::put('/users/{user}/revoke', [UserController::class, 'revoke'])->name('users.revoke');

        Route::get('/blogs/trashed', [BlogsController::class,'trashed'])->name('blogs.trashed');
        Route::resource('blogs', BlogsController::class);
        Route::delete('/blogs/{blog}/trash', [BlogsController::class,'trash'])->name('blogs.trash');
        Route::put('/blogs/{blog}/restore', [BlogsController::class,'restore'])->name('blogs.restore');
        Route::get('/blogs/{blog}/approve', [BlogsController::class,'approve'])->name('blogs.approve');
        Route::get('/blogs/{blog}/reject', [BlogsController::class,'reject'])->name('blogs.reject');


    });
});

require __DIR__.'/auth.php';
