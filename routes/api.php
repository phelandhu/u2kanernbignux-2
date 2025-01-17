<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\API\SurveyController;


Route::group(['prefix' => '/questions', 'as' => 'questions.'], function() {
    Route::get('/', [QuestionController::class, 'list']);
    Route::get('/{id}', [QuestionController::class, 'get'])
    ->where('id', '[1-9][0-9]*');
    Route::get('/survey/{survey_id}/question/{number}', [QuestionController::class, 'getSurveyQuestion'])
    ->where('id', '[1-9][0-9]*');
});

Route::group(['prefix' => '/surveys', 'as' => 'surveys.'], function() {
    Route::get('/', [SurveyController::class, 'index']);
    Route::get('/{id}', [SurveyController::class, 'get'])
        ->where('id', '[1-9][0-9]*');
    Route::get('/questions/{id}', [SurveyController::class, 'list'])
        ->where('id', '[1-9][0-9]*');
});

Route::get('/hello', function () {
    return "Hello World!";
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
