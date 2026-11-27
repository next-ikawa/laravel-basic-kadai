<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CallController;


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

// 投稿一覧ページのルーティング（追加または確認）
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');


// 1. 新しく追加する2つのルーティング（必ず {id} より上に書く！）
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts/store', [PostController::class, 'store'])->name('posts.store');

// ★これを追加（全件CSV出力用）
Route::post('/posts/export', [PostController::class, 'export'])->name('posts.export');

// 2. 可変パラメータ {id} を使うルーティングは下に書く
Route::get('/posts/{id}', [PostController::class, 'show']);

// お気に入り一覧ページ
Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');

// お気に入り選択ページ
Route::get('/favorites/create', [FavoriteController::class, 'create'])->name('favorites.create');

// お気に入り登録処理
Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorites.store');

// お気に入り解除処理
Route::delete('/favorites', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

// アポインターが見る画面
Route::get('/call', [CallController::class, 'index']);

// 管理者が登録・削除する画面
Route::get('/admin', [CallController::class, 'admin']);
Route::post('/admin/script', [CallController::class, 'storeScript']);
Route::delete('/admin/script/{id}', [CallController::class, 'destroyScript']);
Route::post('/admin/qa', [CallController::class, 'storeQa']);
Route::delete('/admin/qa/{id}', [CallController::class, 'destroyQa']);