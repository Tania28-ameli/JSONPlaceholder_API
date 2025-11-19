<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiConsumerController;

Route::get('/', [ApiConsumerController::class, 'index']);
