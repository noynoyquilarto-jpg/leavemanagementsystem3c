<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaticPageController;

Route::get('/', [StaticPageController::class,'home'] );
Route::get('/features', [StaticPageController::class,'features'] );
Route::get('/testemonials', [StaticPageController::class,'testemonials'] );
Route::get('/contact', [StaticPageController::class,'contact'] );
