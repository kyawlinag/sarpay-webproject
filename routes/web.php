<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\PhotoNewsController;
use App\Http\Controllers\SwaesonPostController;
use App\Http\Controllers\PyithuBookController;
use App\Http\Controllers\ShwethwayJournalController;
use App\Http\Controllers\ThutaPadaytharController;
use App\Http\Controllers\SarpayYaychansinController;
use App\Http\Controllers\PyantanController;
use App\Http\Controllers\NewBookController;
use App\Http\Controllers\MonthlyBookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'index'])->name('index');
Route::get('/index', [FrontendController::class, 'index'])->name('index');
//=============
//for new
//==============
Route::get('/news', [FrontendController::class, 'news'])->name('news'); 
Route::get('news/detail/{id}', [FrontendController::class, 'show'])->name('news.detail');
//=============
//for new
//==============
Route::get('/galleries',[FrontendController::class,'galleries'])->name('galleries');

//=============
//for swaeson
//==============
Route::get('/book/swaesone-info',[FrontendController::class,'swaesone_info'])->name('swaesone-info');
Route::get('swaesone-info/detail/{id}', [FrontendController::class, 'swaesone_info_show'])->name('swaesone-info.detail');

//=============
//for Pyithu
//==============
Route::get('/book/pyithu-info',[FrontendController::class,'pyithu_info'])->name('pyithu-info');

Route::get('pyithu-info/detail/{id}',[FrontendController::class, 'pyithu_info_show'])->name('pyithu-info.detail');


Route::get('book/shwethway-info', function () {
    return view('shwethway-info');
});
Route::get('book/shwethway-info/shwethway-book-detail', function () {
    return view('shwethway-book-detail');
});
Route::get('book/thuta-info', function () {
    return view('thuta-info');
});
Route::get('book/thuta-info/thuta-book-detail', function () {
    return view('thuta-book-detail');
});
Route::get('/book/sarpay-yaychansin', function () {
    return view('sarpay-yaychansin');
});
Route::get('/book/sarpay-yaychansin/sarpyayachasin-detail', function () {
    return view('sarpyayachasin-detail');
});
Route::get('/book/pyantan-info', function () {
    return view('pyantan-info');
});
Route::get('/book/pyantan-info/pyantan-detail', function () {
    return view('pyantan-detail');
});
Route::get('/book/history', function () {
    return view('history');
});
Route::get('/book/history-one', function () {
    return view('history-one');
});
Route::get('/book/history-two', function () {
    return view('history-two');
});
Route::get('/book/history-three', function () {
    return view('history-three');
});
Route::get('/book/history-four', function () {
    return view('history-four');
});

Route::get('/book/history-five', function () {
    return view('history-five');
});

Route::get('/book/history-six', function () {
    return view('history-six');
});
Route::get('/book/history-seven', function () {
    return view('history-seven');
});
Route::get('/book/history-eight', function () {
    return view('history-eight');
});
Route::get('/book/history-nine', function () {
    return view('history-nine');
});
Route::get('/book/history-ten', function () {
    return view('history-ten');
});
Route::get('/book/history-eleven', function () {
    return view('history-eleven');
});
Route::get('/book/history-end', function () {
    return view('history-end');
});

//=============
//for new book
//==============
Route::get('/book/new_book',[FrontendController::class,'new_book'])->name('new_book');
Route::get('new_book/detail/{id}', [FrontendController::class, 'new_book_show'])->name('new_book.detail');

Route::get('/libraries/public-lib', function(){
    return view('public-lib');
});
Route::get('/libraries/ref-lib', function(){
    return view('ref-lib');
});
Route::get('/libraries/child-lib', function(){
    return view('child-lib');
});
Route::get('/pages/bookshop', function(){
    return view('bookshop');
});
Route::get('/pages/development', function(){
    return view('development');
});


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    Route::get('/admin/dashboard',[AdminController::class, 'index'])->name('index');

    //category route
    Route::get('/admin/category',[CategoryController::class, 'index'])->name('index');
    // Route::get('/admin/category/create',[CategoryController::class, 'create'])->name('category.create');
    // Route::post('/admin/category',[CategoryController::class, 'store'])->name('category.store');
    // Route::get('/admin/category/edit/{id}',[CategoryController::class, 'edit'])->name('category.edit');
    // Route::put('/admin/category/update/{id}',[CategoryController::class, 'update'])->name('category.update');
    // Route::delete('/admin/category/delete/{id}',[CategoryController::class, 'destroy'])->name('category.delete');
    Route::resource('admin/category', CategoryController::class)->names([
        'index' => 'admin.category.index',
        'create' => 'admin.category.create',
        'store' => 'admin.category.store',
        'edit' => 'admin.category.edit',
        'update' => 'admin.category.update',
        'destroy' => 'admin.category.delete',
    ]);

    Route::resource('admin/news', NewsController::class)->names([
        'index' => 'admin.news.index',
        'create' => 'admin.news.create',
        'store' => 'admin.news.store',
        'edit' => 'admin.news.edit',
        'update' => 'admin.news.update',
        'destroy' => 'admin.news.delete',
    ]);

    Route::resource('admin/photo-news', PhotoNewsController::class)->names([
        'index' => 'admin.photo-news.index',
        'create' => 'admin.photo-news.create',
        'store' => 'admin.photo-news.store',
        'edit' => 'admin.photo-news.edit',
        'update' => 'admin.photo-news.update',
        'destroy' => 'admin.photo-news.delete',
    ]);

    Route::resource('admin/swaeson', SwaesonPostController::class)->names([
        'index' => 'admin.swaeson.index',
        'create' => 'admin.swaeson.create',
        'store' => 'admin.swaeson.store',
        'edit' => 'admin.swaeson.edit',
        'update' => 'admin.swaeson.update',
    ]);
    Route::delete('admin/swaeson/{id}',[SwaesonPostController::class,'destroy'])
        ->name('admin.swaeson.destroy');

    Route::resource('admin/pyithu-book', PyithuBookController::class)->names([
        'index' => 'admin.pyithu-book.index',
        'create' => 'admin.pyithu-book.create',
        'store' => 'admin.pyithu-book.store',
        'edit' => 'admin.pyithu-book.edit',
        'update' => 'admin.pyithu-book.update',
        'destory' => 'admin.pyithu-book.delete',
    ]);

    Route::resource('admin/shwethway-journals', ShwethwayJournalController::class)->names([
        'index' => 'admin.shwethway-journals.index',
        'create' => 'admin.shwethway-journals.create',
        'store' => 'admin.shwethway-journals.store',
        'edit' => 'admin.shwethway-journals.edit',
        'update' => 'admin.shwethway-journals.update',
        'destory' => 'admin.shwethway-journals.delete',
    ]);

    Route::resource('admin/thuta_padaythar', ThutaPadaytharController::class)->names([
        'index' => 'admin.thuta_padaythar.index',
        'create' => 'admin.thuta_padaythar.create',
        'store' => 'admin.thuta_padaythar.store',
        'edit' => 'admin.thuta_padaythar.edit',
        'update' => 'admin.thuta_padaythar.update',
        
    ]);
    Route::delete('admin/thuta_padaythar/{id}', [ThutaPadaytharController::class, 'destroy'])
        ->name('admin.thuta_padaythar.destroy');



    Route::resource('admin/sarpay_yaychansin', SarpayYaychansinController::class)->names([
        'index' => 'admin.sarpay_yaychansin.index',
        'create' => 'admin.sarpay_yaychansin.create',
        'store' => 'admin.sarpay_yaychansin.store',
        'edit' => 'admin.sarpay_yaychansin.edit',
        'update' => 'admin.sarpay_yaychansin.update',
    ]);
    Route::delete('admin/sarpay_yaychansin/{id}',[SarpayYaychansinController::class,'destroy'])
        ->name('admin.sarpay_yaychansin.destroy');

    Route::resource('admin/pyantan', PyantanController::class)->names([
        'index' => 'admin.pyantan.index',
        'create' => 'admin.pyantan.create',
        'store' => 'admin.pyantan.store',
        'edit' => 'admin.pyantan.edit',
        'update' => 'admin.pyantan.update',
    ]);
    Route::delete('admin/pyantan/{id}',[PyantanController::class,'destroy'])
        ->name('admin.pyantan.destroy');

    Route::resource('admin/new_book', NewBookController::class)->names([
        'index' => 'admin.new_book.index',
        'create' => 'admin.new_book.create',
        'store' => 'admin.new_book.store',
        'edit' => 'admin.new_book.edit',
        'update' => 'admin.new_book.update',
    ]);
    Route::delete('admin/new_book/{id}',[NewBookController::class,'destroy'])
        ->name('admin.new_book.destroy');

    Route::resource('admin/monthly_book', MonthlyBookController::class)->names([
        'index' => 'admin.monthly_book.index',
        'create' => 'admin.monthly_book.create',
        'store' => 'admin.monthly_book.store',
        'edit' => 'admin.monthly_book.edit',
        'update' => 'admin.monthly_book.update',
    ]);
    Route::delete('admin/monthly_book/{id}',[MonthlyBookController::class,'destroy'])
        ->name('admin.monthly_book.destroy');
    

});


//Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
