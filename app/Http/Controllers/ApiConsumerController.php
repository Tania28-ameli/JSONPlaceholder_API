<?php

namespace App\Http\Controllers;

use App\Services\ApiService;

class ApiConsumerController extends Controller
{
  protected $api;

  public function __construct(ApiService $api)
  {
    $this->api = $api;
  }

  public function index()
  {
    $usuarios = $this->api->getUsers();
    $posts = $this->api->getPosts();
    $comments = $this->api->getComments();

    // Agregar posts y comentarios a cada usuario
    foreach ($usuarios as &$usuario) {
      $usuarioPosts = array_filter($posts, fn($post) => $post['userId'] == $usuario['id']);
      foreach ($usuarioPosts as &$post) {
        $post['comments'] = array_filter($comments, fn($c) => $c['postId'] == $post['id']);
      }
      $usuario['posts'] = $usuarioPosts;
    }

    return view('usuarios', compact('usuarios'));
  }
}
