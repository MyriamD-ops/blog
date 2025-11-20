<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Models\Post;

//Route::get('/', function () {
//    return view('welcome');
//});


// Page d'accueil
Route::get('/', [PostController::class, 'index'])->name('home');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');





Route::middleware('auth')->group(function () {

// Routes pour les Posts
Route::resource('post', PostController::class);
Route::get('/post/{post}', [PostController::class, 'show'])->name('post.show');
Route::get('/post/{post}/edit', [PostController::class, 'edit'])->name('post.edit');
Route::put('/post/{post}', [PostController::class, 'update'])->name('post.update');
Route::delete('/post/{post}', [PostController::class, 'destroy'])->name('post.destroy');

// Routes pour les commentaires
Route::post('/post/{id}/comment', [CommentController::class, 'store'])->name('comment.store');
Route::get('/comment/{id}/edit', [CommentController::class, 'edit'])->name('comment.edit');
Route::put('/comment/{id}', [CommentController::class, 'update'])->name('comment.update');
Route::delete('/comment/{id}', [CommentController::class, 'destroy'])->name('comment.destroy');

// Routes pour l'espace utilisateur
Route::get('/users', [UserController::class, 'index'])->name('user.index');
Route::get('/user/{user}', [UserController::class, 'show'])->name('users.show');
Route::get('/user/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/update', [UserController::class, 'update'])->name('user.update');


/*
    Route::get('/index', [UserController::class, 'index'])->name('user.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::patch('/profile', [UserController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [UserController::class, 'destroy'])->name('profile.destroy');

    Route::get('/posts', [PostController::class, 'index'])->name('post.index');
    Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::patch('/posts', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/comment', [CommentController::class, 'index'])->name('comments.index');
   // Route::get('/posts/{post}', [CommentController::class, 'show'])->name('posts.show');
  //  Route::get('/posts/create', [CommentController::class, 'create'])->name('posts.create');
    Route::patch('/profile', [CommentController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [CommentController::class, 'destroy'])->name('profile.destroy');
*/

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
