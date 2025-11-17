<?php

use Illuminate\Support\Facades\Route;
use App\Services\ApiService;

Route::get('/', function () {
  return view('/welcome');
});

// Vista de usuarios
Route::get('/usuarios', function (ApiService $api) {
  $users = $api->getUsers();
  return view('usuarios', compact('users'));
});

// Vista de posts por usuario
Route::get('/usuarios/{id}/posts', function ($id, ApiService $api) {
  $posts = $api->getUserPosts($id);
  return view('posts', compact('posts', 'id'));
});

// Vista de comentarios por post
Route::get('/posts/{id}/comentarios', function ($id, ApiService $api) {
  $comments = $api->getPostComments($id);
  return view('comentarios', compact('comments', 'id'));
});
