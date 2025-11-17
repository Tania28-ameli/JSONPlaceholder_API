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
    $users = $this->api->getUsers();
    return view('users', compact('users'));
  }

  public function showPosts($userId)
  {
    $posts = $this->api->getUserPosts($userId);
    return view('posts', compact('posts'));
  }

  public function showComments($postId)
  {
    $comments = $this->api->getPostComments($postId);
    return view('comments', compact('comments'));
  }
}
