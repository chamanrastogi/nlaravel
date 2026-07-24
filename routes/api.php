<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\CategoryTranslationApiController;
use App\Http\Controllers\Api\CourseApiController;
use App\Http\Controllers\Api\CourseTranslationApiController;
use App\Http\Controllers\Api\EnrollmentApiController;
use App\Http\Controllers\Api\LanguageApiController;
use App\Http\Controllers\Api\QuestionApiController;
use App\Http\Controllers\Api\QuestionImportLogApiController;
use App\Http\Controllers\Api\QuestionTranslationApiController;
use App\Http\Controllers\Api\SeriesApiController;
use App\Http\Controllers\Api\SeriesTranslationApiController;
use App\Http\Controllers\Api\SiteSettingApiController;
use App\Http\Controllers\Api\TopicApiController;
use App\Http\Controllers\Api\TopicTranslationApiController;
use App\Http\Controllers\Api\UserAnswerApiController;
use App\Http\Controllers\Api\UserAttemptApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::apiResource('site_settings', SiteSettingApiController::class);
// Route::apiResource('languages', LanguageApiController::class);
// Route::apiResource('categories', CategoryApiController::class);
// Route::apiResource('courses', CourseApiController::class);
// Route::apiResource('series', SeriesApiController::class);
// Route::apiResource('topics', TopicApiController::class);
// Route::apiResource('questions', QuestionApiController::class);
// Route::apiResource('user_attempts', UserAttemptApiController::class);
// Route::apiResource('user_answers', UserAnswerApiController::class);
// Route::apiResource('enrollments', EnrollmentApiController::class);
// Route::apiResource('question_import_logs', QuestionImportLogApiController::class);
// Route::apiResource('category_translations', CategoryTranslationApiController::class);
// Route::apiResource('course_translations', CourseTranslationApiController::class);
// Route::apiResource('series_translations', SeriesTranslationApiController::class);
// Route::apiResource('topic_translations', TopicTranslationApiController::class);
// Route::apiResource('question_translations', QuestionTranslationApiController::class);

Route::apiResource('sliders', \App\Http\Controllers\Api\SliderApiController::class);