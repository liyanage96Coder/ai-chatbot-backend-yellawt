<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ChatController;
use Illuminate\Http\Request;

Route::post('/upload-doc', [DocumentController::class, 'upload']);
Route::post('/chat', [ChatController::class, 'chat']);



Route::get('/log-test', function () {
    \Log::info('Test log entry');
    return 'Log test done.';
});