<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\reviewcontroller;
use App\Http\Controllers\HomeController;



Route::get("/",[HomeController::class , "index"])->name('home');
Route::get("detail/{id}",[HomeController::class , "detail"])->name('detail');
Route::post('reviewSave',[HomeController::class,"reviewSave"])->name('book.reviewSave');

Route::group(['prefix'=>'account'],function(){

    Route::group(['middleware'=>'guest'],function(){
        Route::get('register',[AccountController::class,"register"])->name("account.register");
        Route::post('process',[AccountController::class,"process"])->name('account.process');
        Route::get('login',[AccountController::class,"login"])->name("account.login");
        Route::post('authentication',[AccountController::class,"authentication"])->name('account.authentication');

 });

    Route::group(['middleware'=>'auth'],function(){
        Route::get('profile',[AccountController::class,"profile"])->name("account.profile");
        Route::post('postchangepassword',[AccountController::class,"postchangepassword"])->name("account.postchangepassword");
        Route::get('changepassword',[AccountController::class,"changepassword"])->name("account.changepassword");
        Route::post('updateuserprofile',[AccountController::class,"updateuserprofile"])->name("account.updateuserprofile");
        Route::get('userlist',[AccountController::class,"userlist"])->name("user.list");
        Route::get('logout',[AccountController::class,"logout"])->name("account.logout");
    });

});

Route::group(['prefix'=>'book'],function(){

    Route::group(['middleware'=>'auth'],function(){
        Route::get('create',[BookController::class,"create"])->name("book.create");
        Route::get('list',[BookController::class,"index"])->name("book.list");
        Route::post('postbook',[BookController::class,"postbook"])->name('book.post');
        Route::get('deletebook/{id}',[BookController:: class,"deletebook"])->name("book.delete");
        Route::get('editbook/{id}',[BookController:: class,"editbook"])->name("book.edit");
        Route::post('updatebook',[BookController::class,"updatebook"])->name('book.updatebook');
        Route::get('bookcheckstatus',[BookController::class,"checkstatus"])->name("book.checkstatus");

    });
});

Route::group(['prefix'=>'review'],function(){

    Route::group(['middleware'=>'auth'],function(){
        Route::get('list',[reviewcontroller::class,"index"])->name("review.list");
        Route::get('myreview',[reviewcontroller::class,"myreview"])->name("review.myreview");
        Route::get('myreview-delete/{id}',[reviewcontroller::class,"review_delete"])->name("review.delete");
        Route::get('myreview-edit/{id}',[reviewcontroller::class,"review_edit"])->name("review.edit");
        Route::post('review-update',[reviewcontroller::class,"review_update"])->name('review.update');
        Route::get('checkstatus',[reviewcontroller::class,"checkstatus"])->name("review.checkstatus");

    });
});

