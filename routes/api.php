<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route:: apiResource('user',UserController::class);
Route:: get('user/all/paginated', [userController::class, 'getALLpaginated']);