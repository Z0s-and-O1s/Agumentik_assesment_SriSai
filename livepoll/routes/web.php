<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PollController;
use App\Http\Controllers\VoteController;

Route::get('/', function () {
    return redirect('/login');
});


Route::middleware('auth')->group(function () {

    Route::get('/admin/poll/create', [PollController::class, 'create']);
    Route::post('/admin/poll/store', [PollController::class, 'store']);

    Route::get('/polls', [PollController::class, 'index']);
    Route::get('/polls/{id}', [PollController::class, 'show']);

    Route::post('/vote', [VoteController::class, 'store']);
    Route::get('/poll-results/{pollId}', [VoteController::class, 'results']);

    Route::get('/admin/poll/{pollId}', [VoteController::class, 'adminView']);
    Route::post('/admin/release', [VoteController::class, 'releaseIp']);

    Route::get('/admin/polls', [PollController::class, 'adminPolls']);

});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::post('/vote', [VoteController::class, 'store']);
