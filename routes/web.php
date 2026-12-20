<?php

use App\Http\Controllers\BlogPageController;
use App\Http\Controllers\TrashPageController;
use App\Http\Controllers\UiApi\BlogController as UiApiBlogController;
use App\Http\Controllers\UiApi\CommentController as UiApiCommentController;
use App\Http\Controllers\UiApi\ReferenceController as UiApiReferenceController;
use App\Http\Controllers\UiApi\TrashController as UiApiTrashController;
use App\Http\Controllers\UiApi\UserController as UiApiUserController;
use App\Http\Controllers\UserPageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/users');

Route::get('/users', [UserPageController::class, 'index'])->name('users.index');
Route::get('/users/new', [UserPageController::class, 'create'])->name('users.create');
Route::get('/users/{id}/edit', [UserPageController::class, 'edit'])
    ->whereNumber('id')
    ->name('users.edit');

Route::get('/blogs', [BlogPageController::class, 'index'])->name('blogs.index');
Route::get('/blogs/new', [BlogPageController::class, 'create'])->name('blogs.create');
Route::get('/blogs/{id}', [BlogPageController::class, 'show'])
    ->whereNumber('id')
    ->name('blogs.show');
Route::get('/blogs/{id}/edit', [BlogPageController::class, 'edit'])
    ->whereNumber('id')
    ->name('blogs.edit');

Route::get('/trash', [TrashPageController::class, 'index'])->name('trash.index');

Route::prefix('ui-api')->name('ui-api.')->group(function () {
    Route::get('/statuses', [UiApiReferenceController::class, 'statuses'])->name('statuses');
    Route::get('/categories', [UiApiReferenceController::class, 'categories'])->name('categories');
    Route::get('/tags', [UiApiReferenceController::class, 'tags'])->name('tags');

    Route::get('/users', [UiApiUserController::class, 'index'])->name('users.index');
    Route::get('/users/options', [UiApiUserController::class, 'options'])->name('users.options');
    Route::get('/users/{id}', [UiApiUserController::class, 'show'])->whereNumber('id')->name('users.show');
    Route::post('/users', [UiApiUserController::class, 'store'])->name('users.store');
    Route::put('/users/{id}', [UiApiUserController::class, 'update'])->whereNumber('id')->name('users.update');
    Route::delete('/users/{id}', [UiApiUserController::class, 'destroy'])->whereNumber('id')->name('users.destroy');

    Route::get('/blogs', [UiApiBlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/{id}', [UiApiBlogController::class, 'show'])->whereNumber('id')->name('blogs.show');
    Route::post('/blogs', [UiApiBlogController::class, 'store'])->name('blogs.store');
    Route::put('/blogs/{id}', [UiApiBlogController::class, 'update'])->whereNumber('id')->name('blogs.update');
    Route::delete('/blogs/{id}', [UiApiBlogController::class, 'destroy'])->whereNumber('id')->name('blogs.destroy');

    Route::get('/blogs/{blogId}/comments', [UiApiCommentController::class, 'index'])->whereNumber('blogId')->name('comments.index');
    Route::post('/blogs/{blogId}/comments', [UiApiCommentController::class, 'store'])->whereNumber('blogId')->name('comments.store');
    Route::delete('/comments/{id}', [UiApiCommentController::class, 'destroy'])->whereNumber('id')->name('comments.destroy');

    Route::get('/trash/users', [UiApiTrashController::class, 'users'])->name('trash.users');
    Route::get('/trash/blogs', [UiApiTrashController::class, 'blogs'])->name('trash.blogs');
    Route::post('/trash/users/{id}/restore', [UiApiTrashController::class, 'restoreUser'])->whereNumber('id')->name('trash.users.restore');
    Route::post('/trash/blogs/{id}/restore', [UiApiTrashController::class, 'restoreBlog'])->whereNumber('id')->name('trash.blogs.restore');
    Route::delete('/trash/users/{id}', [UiApiTrashController::class, 'destroyUser'])->whereNumber('id')->name('trash.users.destroy');
    Route::delete('/trash/blogs/{id}', [UiApiTrashController::class, 'destroyBlog'])->whereNumber('id')->name('trash.blogs.destroy');
});
