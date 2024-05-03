<?php

use App\Models\Article;
use App\Models\User;
use Faker\Guesser\Name;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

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
    // return "Hello World";
    return redirect()->route('articles');
});

Route::group(['prefix' => 'email', 'namespace'=>'Frontend'], function () {
    Route::get('welcome', function () {

        $user = auth()->user() ?? "[Name Placeholder]";
        // Pass the user's first name to the view
        return view('mail.welcome_mail', ['user' => $user]);
    });
    Route::get('sample', function () {

        // Pass the user's first name to the view
        return view('mail.email-template');
    });
    Route::get('reset-password', function () {

        // Pass the user's first name to the view
        return view('mail.auth-reset-password');
    });
    Route::get('account-locked', function () {

        // Pass the user's first name to the view
        return view('mail.auth-account-locked');
    });
    // Route::get('old-reset-password', function () {
    //     // Pass the user's first name to the view
    //     return view('mail.reset_password');
    // });
    Route::get('email-otp', function () {

        // Pass the user's first name to the view
        return view('mail.auth-login-otp');
    });
    Route::get('user-create', function () {

        // Pass the user's first name to the view
        return view('mail.user-create-user');
    });
    Route::get('user-reset-password', function () {

        // Pass the user's first name to the view
        return view('mail.user-reset-password');
    });
    Route::get('testing', ['uses' => 'EmailController@sendEmail'])->name('send.email');
});


Auth::routes([
    'verify' => true
]);



Route::group(['namespace' => 'Frontend'], function () {

    // Authentication
    Route::group(['prefix' => 'auth'], function () {
        Route::group(['middleware' => 'guest'], function () {
            Route::get('/', function () {
                return redirect()->route('auth.view.login');
            });
            Route::post('register', ['uses' => 'AuthController@register'])->name('auth.register');
            Route::get('signup', ['uses' => 'AuthController@signup'])->name('auth.view.register');
            Route::post('login', ['uses' => 'AuthController@login'])->name('auth.login');
            Route::get('signin', ['uses' => 'AuthController@signin'])->name('auth.view.login');
        });
        Route::post('logout', ['uses' => 'AuthController@logout'])->name('auth.logout');

        // Github Authentication
        Route::get('github/redirect', ['uses' => 'GithubController@redirect'])->name('github.login');
        Route::get('github/callback', ['uses' => 'GithubController@callback'])->name('github.callback');
        // Google Authentication
        Route::get('google/redirect', ['uses' => 'GoogleController@redirect'])->name('google.login');
        Route::get('google/callback', ['uses' => 'GoogleController@callback'])->name('google.callback');
        // Tiktok Authentication
        Route::get('tiktok/redirect', ['uses' => 'TiktokController@redirect'])->name('tiktok.login');
        Route::get('tiktok/callback', ['uses' => 'TiktokController@callback'])->name('tiktok.callback');
        // Bitbucket Authentication
        Route::get('bitbucket/redirect', ['uses' => 'BitBucketController@redirect'])->name('bitbucket.login');
        Route::get('bitbucket/callback', ['uses' => 'BitBucketController@callback'])->name('bitbucket.callback');

        //Email Verification
        Route::get('/email/verify', function () {
            return view('auth.verify-email');
        })->middleware(['auth'])->name('verification.notice');

        Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
            $request->fulfill();

            return redirect('/')->with('success', 'Verification link sent! Please check your mail box');;
        })->middleware(['auth', 'signed'])->name('verification.verify');

        Route::post('/email/verification-notification', function (Request $request) {
            $request->user()->sendEmailVerificationNotification();

            return back()->with('success', 'Verification link sent! Please check your mail box');
        })->middleware(['auth', 'throttle:6,1'])->name('verification.send');
    });

    //Protected Routes
    Route::group(['middleware' => ['auth']], function () {

        // Admin
        Route::group(['prefix' => 'admin'], function () {
            Route::get('/', function () {
                // return "Hello World";
                return redirect()->route('categories');
            });
        });

        // Profile
        Route::group(['prefix' => 'profile'], function () {
            Route::get('/', function () {
                // return "Hello World";
                return redirect()->route('profile.show');
            });

            Route::get('show', ['uses' => 'UserController@show'])->name('profile.show');
            Route::get('edit/{id}', ['uses' => 'UserController@edit'])->name('profile.edit');
            Route::put('updating/{id}', ['uses' => 'UserController@update'])->name('profile.update');
            Route::delete('destroy/{id}', ['uses' => 'UserController@destroy'])->name('profile.delete');
        });

        // User
        Route::group(['prefix' => 'user'], function () {
            Route::get('/', function () {
                // return "Hello World";
                return redirect()->route('users');
            });

            
            Route::get('list', ['uses' => 'UserController@index'])->name('users');
            Route::get('create', ['uses' => 'UserController@create'])->name('user.create');
            Route::post('store', ['uses' => 'UserController@store'])->name('user.store');
            Route::get('edit/{id}', ['uses' => 'UserController@edit'])->name('user.edit');
            Route::put('updating/{id}', ['uses' => 'UserController@update'])->name('user.update');
            Route::delete('destroy/{id}', ['uses' => 'UserController@destroy'])->name('user.delete');
        });


        // Article
        Route::group(['prefix' => 'article'], function () {
            Route::get('/', function () {
                // return "Hello World";
                return redirect()->route('articles');
            });
            Route::get('lists', ['uses' => 'ArticleController@index'])->name('articles');
            Route::get('my-list', ['uses' => 'ArticleController@my_index'])->name('my.articles');
            Route::get('load-more', 'ArticleController@load_more')->name('articles.load_more');
            // Route::get('lists/category/{id}', ['uses' => 'ArticleController@show_by_category'])->name('article.category');
            Route::get('show/{id}', ['uses' => 'ArticleController@show'])->name('article.show');
            // create article
            Route::get('create', ['uses' => 'ArticleController@create', 'middleware' => 'verified'])->name('article.create');
            Route::post('store', ['uses' => 'ArticleController@store'])->name('article.store');
            // update article
            Route::get('edit/{id}', ['uses' => 'ArticleController@edit'])->name('article.edit');
            Route::put('updating/{id}', ['uses' => 'ArticleController@update'])->name('article.update');
            // // delete article
            Route::delete('destroy/{id}', ['uses' => 'ArticleController@destroy'])->name('article.delete');
        });

        // Category
        Route::group(['prefix' => 'category'], function () {
            Route::get('/', function () {
                // return "Hello World";
                return redirect()->route('categories');
            });
            Route::get('/lists', ['uses' => 'CategoryController@index'])->name('categories');
            Route::get('show/{id}', ['uses' => 'CategoryController@show'])->name('category.show');
            // create article
            Route::get('create', ['uses' => 'CategoryController@create'])->name('category.create');
            Route::post('store', ['uses' => 'CategoryController@store'])->name('category.store');
            // update article
            Route::get('edit/{id}', ['uses' => 'CategoryController@edit'])->name('category.edit');
            Route::put('update/{id}', ['uses' => 'CategoryController@update'])->name('category.update');
            // // delete article
            Route::delete('destroy/{id}', ['uses' => 'CategoryController@destroy'])->name('category.delete');
        });
    });
});
