<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;

Route::get('/', function () {
    return view('home', ["title" => "Home Page"]);
});

Route::get('/about', function () {
    return view('about', ["title" => "Page About"]);
});

Route::get('/posts', function () {
    // $posts = Post::with(['author', 'categories'])->latest()->get();
    return view('posts', ['title' => 'Ini halaman blug', 'posts' => post::all()]);
});

Route::get('/posts/{post:slug}', function (Post $post) {

    //$post = Post::find($id);

    return view('post', ['title' => 'Single Post', 'post' => $post]);
});
// SUP SUO SUO

Route::get('/authors/{user:username}', function (User $user) {
    // $posts = $user->posts->load('author', 'categories');
    return view('posts', ['title' => count($user->posts) . ' Articles by' . $user->name, 'posts' => $user->posts]);
});

Route::get('/categories/{category:slug}', function (Category $category) {
    // $posts = $category->posts->load('author', 'categories');

    return view('posts', ['title' => 'Posts in Category: ' . $category->name, 'posts' => $category->posts]);
});


//
Route::get('/contact', function () {
    return view('contact', ["title" => "Contact Page"]);
});
