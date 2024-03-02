<?php

use App\Http\Controllers\ArticleController\Frontend;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {
    return "Hello World";
});

// Authentication
Route::group(["prefix" => 'auth'], function () {
    Route::post('register', ['uses' => 'AuthController@register'])->name('auth.register');
    Route::get('signup', ['uses' => 'AuthController@register'])->name('view.register');
    Route::post('login', ['uses' => 'AuthController@register'])->name('auth.login');
    Route::get('signin', ['uses' => 'AuthController@register'])->name('view.login');
    Route::post('logout', ['uses' => 'AuthController@logout'])->name('auth.logoout');
});

Route::group(["prefix" => 'article', "namespace" => "Frontend"], function () {
    Route::get('lists', ['uses' => 'ArticleController@index'])->name("articles");
    Route::get('details/{id}', ['uses' => 'ArticleController@show'])->name("article.detail");
    // create article
    Route::get('create', ['uses' => 'ArticleController@create'])->name("article.create");
    Route::post('store', ['uses' => 'ArticleController@store'])->name("article.store");
    // update article
    Route::get('edit/{id}', ['uses' => 'ArticleController@edit'])->name("article.edit");
    Route::put('update/{id}', ['uses' => 'ArticleController@update'])->name("article.update");
    // // delete article
    Route::delete('destroy/{id}', ['uses' => 'ArticleController@destroy'])->name("article.delete");
});
