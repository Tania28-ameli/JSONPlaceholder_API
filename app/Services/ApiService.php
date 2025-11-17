<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
  protected $baseUrl;

  public function __construct()
  {
    $this->baseUrl = env('API_BASE_URL');
  }

  public function getUsers()
  {
    return Http::get($this->baseUrl . '/users')->json();
  }

  public function getUserPosts($userId)
  {
    return Http::get($this->baseUrl . "/users/{$userId}/posts")->json();
  }

  public function getPostComments($postId)
  {
    return Http::get($this->baseUrl . "/posts/{$postId}/comments")->json();
  }
}
