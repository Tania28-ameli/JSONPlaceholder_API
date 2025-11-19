<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ApiService
{
  protected $baseUrl;

  public function __construct()
  {
    $this->baseUrl = env('API_BASE_URL', 'https://jsonplaceholder.typicode.com');
  }

  public function getUsers()
  {
    return Http::get("{$this->baseUrl}/users")->json();
  }

  public function getPosts()
  {
    return Http::get("{$this->baseUrl}/posts")->json();
  }

  public function getComments()
  {
    return Http::get("{$this->baseUrl}/comments")->json();
  }
}
