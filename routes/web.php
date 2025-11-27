<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ArticleUserController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\HomeController;




Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

// Login
Route::get('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'registerView']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->middleware('role:Admin,User');

Route::get('/dashboard', [HomeController::class, 'index'])->name('pages.dashboard');


Route::get('/gallery', [ArticleController::class, 'index'])->middleware('role:Admin,User')->name('pages.articles.gallery');
Route::get('/gallery_user', [ArticleUserController::class, 'user'])->middleware('role:Admin,User')->name('pages.articles.gallery_user');

Route::get('/album_admin', function () {
    return view('pages.album.album-admin.album_admin');
})->middleware('role:Admin,User');

Route::get('/album_user', function () {
    return view('pages.album.album-user.album_user');
})->middleware('role:Admin,User');

Route::get('/kontak', function () {
    return view('pages.kontak');
})->middleware('role:Admin,User');

Route::get('/news', function () {
    return view('pages.news');
})->middleware('role:Admin,User');

// Notifikasi 
Route::get('/notifications', function () {
    return view('pages.notifications');
});
Route::post('/notification/{id}/read', function ($id) {
    $notification = \Illuminate\Support\Facades\DB::table('notifications')->where('id', $id);
    $notification->update([
        'read_at' => \Illuminate\Support\Facades\DB::raw('CURRENT_TIMESTAMP'),
    ]);

    $dataArray = json_decode($notification->firstOrFail()->data, true);

    if (isset($dataArray['complaint_id'])) {
        return redirect('/complaint');
    }
    return back();
})->middleware('role:Admin,User');

// Data Siswa
Route::get('/resident', [ResidentController::class, 'index'])->middleware('role:Admin')->name('resident.index');
Route::get('/resident/create', [ResidentController::class, 'create'])->middleware('role:Admin')->name('resident.create');
Route::get('/resident/{id}', [ResidentController::class, 'edit'])->middleware('role:Admin')->name('resident.edit');
Route::post('/resident', [ResidentController::class, 'store'])->middleware('role:Admin')->name('resident.store');
Route::put('/resident/{id}', [ResidentController::class, 'update'])->middleware('role:Admin')->name('resident.update');
Route::delete('/resident/{id}', [ResidentController::class, 'destroy'])->middleware('role:Admin')->name('resident.destroy');

// Registerasi
Route::get('/account-list', [UserController::class, 'account_list_view'])->middleware('role:Admin');
Route::get('/account-request', [UserController::class, 'account_request_view'])->middleware('role:Admin');
Route::post('/account-request/approval/{id}', [UserController::class, 'account_approval'])->middleware('role:Admin');

//Profile 
Route::get('/profile', [UserController::class, 'profile_view'])->middleware('role:Admin,User');
Route::post('/profile/{id}', [UserController::class, 'update_profile'])->middleware('role:Admin,User');
Route::get('/change-password', [UserController::class, 'change_password_view'])->middleware('role:Admin,User');
Route::post('/change-password/{id}', [UserController::class, 'change_password'])->middleware('role:Admin,User');

// Postingan Bersama    
Route::resource('articles', ArticleController::class);
Route::get('/articles', [ArticleController::class, 'index'])->middleware('role:Admin,User')->name('articles.index');
Route::get('/articles/create', [ArticleController::class, 'create'])->middleware('role:Admin,User')->name('articles.create');
Route::post('/articles', [ArticleController::class, 'store'])->middleware('role:Admin,User')->name('articles.store');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->middleware('role:Admin,User')->name('articles.show');
Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->middleware('role:Admin,User')->name('articles.edit');
Route::put('/articles/{article}', [ArticleController::class, 'update'])->middleware('role:Admin,User')->name('articles.update');
Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->middleware('role:Admin,User')->name('articles.destroy');

// Berita Bersama
Route::resource('news', NewsController::class);
Route::get('/news', [NewsController::class, 'index'])->middleware('role:Admin,User')
->name('news.index');

Route::get('/news/create', [NewsController::class, 'create'])
    ->middleware('role:Admin')
    ->name('news.create');

Route::post('/news', [NewsController::class, 'store'])
    ->middleware('role:Admin')
    ->name('news.store');

Route::get('/news/{news}', [NewsController::class, 'show'])
    ->middleware('role:Admin,User')
    ->name('news.show');

Route::get('/news/{news}/edit', [NewsController::class, 'edit'])
    ->middleware('role:Admin')
    ->name('news.edit');

Route::put('/news/{news}', [NewsController::class, 'update'])
    ->middleware('role:Admin')
    ->name('news.update');

Route::delete('/news/{news}', [NewsController::class, 'destroy'])
    ->middleware('role:Admin')
    ->name('news.destroy');


// Aduan Siswa 
Route::get('/complaint', [ComplaintController::class, 'index'])->middleware('role:Admin,User')->name('complaint.index');
Route::get('/complaint/create', [ComplaintController::class, 'create'])->middleware('role:User')->name('complaint.create');
Route::get('/complaint/{id}', [ComplaintController::class, 'edit'])->middleware('role:User')->name('complaint.edit');
Route::post('/complaint', [ComplaintController::class, 'store'])->middleware('role:User')->name('complaint.store');
Route::put('/complaint/{id}', [ComplaintController::class, 'update'])->middleware('role:User')->name('complaint.update');
Route::delete('/complaint/{id}', [ComplaintController::class, 'destroy'])->middleware('role:User')->name('complaint.destroy');
Route::post('/complaint/update-status/{id}', [ComplaintController::class, 'update_status'])->middleware('role:Admin')->name('complaint.destroy');


// // Album Admin
// Route::resource('articles', AlbumAdminController::class);
// Route::get('/articles', [AlbumAdminController::class, 'index'])->middleware('role:Admin')->name('articles.index');
// Route::get('/articles/create', [AlbumAdminController::class, 'create'])->middleware('role:Admin')->name('articles.create');
// Route::post('/articles', [AlbumAdminController::class, 'store'])->middleware('role:Admin')->name('articles.store');
// Route::get('/articles/{article}', [AlbumAdminController::class, 'show'])->middleware('role:Admin')->name('articles.show');
// Route::get('/articles/{article}/edit', [AlbumAdminController::class, 'edit'])->middleware('role:Admin')->name('articles.edit');
// Route::put('/articles/{article}', [AlbumAdminController::class, 'update'])->middleware('role:Admin')->name('articles.update');
// Route::delete('/articles/{article}', [AlbumAdminController::class, 'destroy'])->middleware('role:Admin')->name('articles.destroy');