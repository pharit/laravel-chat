<?php

use Illuminate\Support\Facades\Route;
use Iaa\Chat\Http\Controllers\ConversationController;
use Iaa\Chat\Http\Controllers\MessageController;

Route::group([
    'prefix' => 'chat',
    'middleware' => config('chat.middleware'),
], function () {
    Route::get('conversations', [ConversationController::class, 'index']);
    Route::post('conversations', [ConversationController::class, 'store']);
    Route::get('conversations/{conversation}', [ConversationController::class, 'show']);
    Route::post('conversations/{conversation}/participants', [ConversationController::class, 'addParticipant']);
    Route::delete('conversations/{conversation}/participants/{user}', [ConversationController::class, 'removeParticipant']);

    Route::get('conversations/{conversation}/messages', [MessageController::class, 'index']);
    Route::post('conversations/{conversation}/messages', [MessageController::class, 'store']);
});


