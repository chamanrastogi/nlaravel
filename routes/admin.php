<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\CategoryTranslationController;
use App\Http\Controllers\Backend\CourseController;
use App\Http\Controllers\Backend\CourseTranslationController;
use App\Http\Controllers\Backend\EnrollmentController;
use App\Http\Controllers\Backend\ImagePresetsController;
use App\Http\Controllers\Backend\LanguageController;
use App\Http\Controllers\Backend\QuestionController;
use App\Http\Controllers\Backend\QuestionImportLogController;
use App\Http\Controllers\Backend\QuestionTranslationController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\SeriesController;
use App\Http\Controllers\Backend\SeriesTranslationController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\TopicController;
use App\Http\Controllers\Backend\TopicTranslationController;
use App\Http\Controllers\Backend\UserAnswerController;
use App\Http\Controllers\Backend\UserAttemptController;
use App\Http\Controllers\Backend\UserRoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Admin Group Middleware
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Admin Dashboard All Routes
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard', 'AdminDashboard')->name('admin.dashboard');
        // Admin User All Route
        Route::get('/all/admin', 'AllAdmin')->name('all.admin');
        Route::get('/add/admin', 'AddAdmin')->name('admin.create');
        Route::post('/store/admin', 'StoreAdmin')->name('store.admin');
        Route::get('/edit/admin/{id}', 'EditAdmin')->name('edit.admin');
        Route::put('/update/admin/{id}', 'UpdateAdmin')->name('update.admin');
        Route::post('/delete/admin', 'DeleteAdmin')->name('admin.delete');
        Route::post('/admin/status', 'StatusAdmin')->name('admin.status');
    });

    // Image Preset All Routes
    Route::resource('image_preset', ImagePresetsController::class)
        ->middlewareFor(['index', 'show'], 'can:image_preset.index')
        ->middlewareFor(['create', 'store'], 'can:image_preset.create')
        ->middlewareFor(['edit', 'update'], 'can:image_preset.update');
    Route::post('/image_preset/status', [ImagePresetsController::class, 'StatusUpdate'])->middleware('can:image_preset.status')->name('image_preset.status');
    Route::post('/image_preset/delete', [ImagePresetsController::class, 'delete'])->middleware('can:image_preset.delete')->name('image_preset.delete');

    // SMTP and Site Setting  All Route
    Route::controller(SettingController::class)->group(function () {
        Route::get('/site/setting', 'SiteSetting')->middleware('can:site.setting')->name('site.setting');
        Route::patch('/update/site/setting/{id}', 'UpdateSiteSetting')->name('update.site.setting');
        Route::get('/smtp/setting', 'SmtpSetting')->middleware('can:smtp.setting')->name('smtp.setting');
        Route::patch('/update/smpt/setting/{id}', 'UpdateSmtpSetting')->name('update.smpt.setting');
    });
    // Permission All Route
    Route::resource('permission', RoleController::class)
        ->middlewareFor(['index', 'show'], 'can:permission.index')
        ->middlewareFor(['create', 'store'], 'can:permission.create')
        ->middlewareFor(['edit', 'update'], 'can:permission.edit');
    Route::post('/permission/delete', [RoleController::class, 'delete'])->middleware('can:permission.delete')->name('permission.delete');

    Route::resource('roles', UserRoleController::class)
        ->middlewareFor(['index', 'show'], 'can:role.index')
        ->middlewareFor(['create', 'store'], 'can:role.create')
        ->middlewareFor(['edit', 'update'], 'can:role.edit');
    Route::post('/roles/delete', [UserRoleController::class, 'delete'])->middleware('can:role.delete')->name('roles.delete');

    Route::controller(RoleController::class)->group(function () {
        Route::get('/import/permission', 'ImportPermission')->name('import.permission');
        Route::get('/export', 'Export')->name('export');
        Route::post('/import', 'Import')->name('import');
        Route::get('/add/roles/permission', 'AddRolesPermission')->name('add.roles.permission');
        Route::post('/role/permission/store', 'RolePermissionStore')->name('role.permission.store');
        Route::get('/all/roles/permission', 'AllRolesPermission')->name('all.roles.permission');
        Route::get('/admin/edit/roles/{id}', 'AdminEditRoles')->name('admin.edit.roles');
        Route::patch('/admin/roles/update/{id}', 'AdminRolesUpdate')->name('admin.roles.update');
        Route::post('/admin/delete', 'AdminDeleteRoles')->name('admin.delete.roles');
    });
    Route::controller(UserController::class)->group(function () {
        // User All Routes
        Route::get('/users', 'AllUsers')->name('admin.users');
        Route::get('/users/add', 'UserAdd')->name('admin.user_add');
        Route::post('/users/store', 'UserStore')->name('admin.user_store');
        Route::get('/users/edit/{id}', 'UserEdit')->name('admin.user_edit');
        Route::put('/users/update', 'UserUpdate')->name('admin.user_update');
        Route::put('/users/status', 'UserStatusUpdate')->name('admin.user_status');
        Route::delete('/users/delete/{id}', 'UserDelete')->name('admin.user_delete');
    });



    Route::resource('languages', LanguageController::class)
        ->middlewareFor(['index'], 'can:language.index')
        ->middlewareFor(['create'], 'can:language.create')
        ->middlewareFor(['edit'], 'can:language.edit');
    Route::post('/languages/status', [LanguageController::class, 'StatusUpdate'])->middleware('can:language.status')->name('language.status');
    Route::post('/languages/delete', [LanguageController::class, 'delete'])->middleware('can:language.delete')->name('language.delete');

    Route::resource('categories', CategoryController::class)
        ->middlewareFor(['index', 'show'], 'can:category.index')
        ->middlewareFor(['create', 'store'], 'can:category.create')
        ->middlewareFor(['edit', 'update'], 'can:category.update');
    Route::post('/categories/status', [CategoryController::class, 'StatusUpdate'])->middleware('can:category.status')->name('categories.status');
    Route::post('/categories/delete', [CategoryController::class, 'delete'])->middleware('can:category.delete')->name('categories.delete');

    Route::resource('courses', CourseController::class)
        ->middlewareFor(['index', 'show'], 'can:course.index')
        ->middlewareFor(['create', 'store'], 'can:course.create')
        ->middlewareFor(['edit', 'update'], 'can:course.update');
    Route::post('/courses/status', [CourseController::class, 'StatusUpdate'])->middleware('can:course.status')->name('courses.status');
    Route::post('/courses/delete', [CourseController::class, 'delete'])->middleware('can:course.delete')->name('courses.delete');

    Route::resource('series', SeriesController::class)
        ->middlewareFor(['index', 'show'], 'can:series.index')
        ->middlewareFor(['create', 'store'], 'can:series.create')
        ->middlewareFor(['edit', 'update'], 'can:series.update');
    Route::post('/series/status', [SeriesController::class, 'StatusUpdate'])->middleware('can:series.status')->name('series.status');
    Route::post('/series/delete', [SeriesController::class, 'delete'])->middleware('can:series.delete')->name('series.delete');

    Route::resource('topics', TopicController::class)
        ->middlewareFor(['index', 'show'], 'can:topic.index')
        ->middlewareFor(['create', 'store'], 'can:topic.create')
        ->middlewareFor(['edit', 'update'], 'can:topic.update');
    Route::post('/topics/status', [TopicController::class, 'StatusUpdate'])->middleware('can:topic.status')->name('topics.status');
    Route::post('/topics/delete', [TopicController::class, 'delete'])->middleware('can:topic.delete')->name('topics.delete');

    Route::resource('questions', QuestionController::class)
        ->middlewareFor(['index', 'show'], 'can:question.index')
        ->middlewareFor(['create', 'store'], 'can:question.create')
        ->middlewareFor(['edit', 'update'], 'can:question.update');
    Route::post('/questions/status', [QuestionController::class, 'StatusUpdate'])->middleware('can:question.status')->name('questions.status');
    Route::post('/questions/delete', [QuestionController::class, 'delete'])->middleware('can:question.delete')->name('questions.delete');

    Route::resource('user_attempts', UserAttemptController::class)
        ->middlewareFor(['index', 'show'], 'can:user_attempt.index')
        ->middlewareFor(['create', 'store'], 'can:user_attempt.create')
        ->middlewareFor(['edit', 'update'], 'can:user_attempt.update');
    Route::post('/user_attempts/status', [UserAttemptController::class, 'StatusUpdate'])->middleware('can:user_attempt.status')->name('user_attempts.status');
    Route::post('/user_attempts/delete', [UserAttemptController::class, 'delete'])->middleware('can:user_attempt.delete')->name('user_attempts.delete');

    Route::resource('user_answers', UserAnswerController::class)
        ->middlewareFor(['index', 'show'], 'can:user_answer.index')
        ->middlewareFor(['create', 'store'], 'can:user_answer.create')
        ->middlewareFor(['edit', 'update'], 'can:user_answer.update');
    Route::post('/user_answers/status', [UserAnswerController::class, 'StatusUpdate'])->middleware('can:user_answer.status')->name('user_answers.status');
    Route::post('/user_answers/delete', [UserAnswerController::class, 'delete'])->middleware('can:user_answer.delete')->name('user_answers.delete');

    Route::resource('enrollments', EnrollmentController::class)
        ->middlewareFor(['index', 'show'], 'can:enrollment.index')
        ->middlewareFor(['create', 'store'], 'can:enrollment.create')
        ->middlewareFor(['edit', 'update'], 'can:enrollment.update');
    Route::post('/enrollments/status', [EnrollmentController::class, 'StatusUpdate'])->middleware('can:enrollment.status')->name('enrollments.status');
    Route::post('/enrollments/delete', [EnrollmentController::class, 'delete'])->middleware('can:enrollment.delete')->name('enrollments.delete');

    Route::resource('question_import_logs', QuestionImportLogController::class)
        ->middlewareFor(['index', 'show'], 'can:question_import_log.index')
        ->middlewareFor(['create', 'store'], 'can:question_import_log.create')
        ->middlewareFor(['edit', 'update'], 'can:question_import_log.update');
    Route::post('/question_import_logs/status', [QuestionImportLogController::class, 'StatusUpdate'])->middleware('can:question_import_log.status')->name('question_import_logs.status');
    Route::post('/question_import_logs/delete', [QuestionImportLogController::class, 'delete'])->middleware('can:question_import_log.delete')->name('question_import_logs.delete');

    Route::resource('category_translations', CategoryTranslationController::class)
        ->middlewareFor(['index', 'show'], 'can:category_translation.index')
        ->middlewareFor(['create', 'store'], 'can:category_translation.create')
        ->middlewareFor(['edit', 'update'], 'can:category_translation.update');
    Route::post('/category_translations/status', [CategoryTranslationController::class, 'StatusUpdate'])->middleware('can:category_translation.status')->name('category_translations.status');
    Route::post('/category_translations/delete', [CategoryTranslationController::class, 'delete'])->middleware('can:category_translation.delete')->name('category_translations.delete');

    Route::resource('course_translations', CourseTranslationController::class)
        ->middlewareFor(['index', 'show'], 'can:course_translation.index')
        ->middlewareFor(['create', 'store'], 'can:course_translation.create')
        ->middlewareFor(['edit', 'update'], 'can:course_translation.update');
    Route::post('/course_translations/status', [CourseTranslationController::class, 'StatusUpdate'])->middleware('can:course_translation.status')->name('course_translations.status');
    Route::post('/course_translations/delete', [CourseTranslationController::class, 'delete'])->middleware('can:course_translation.delete')->name('course_translations.delete');

    Route::resource('series_translations', SeriesTranslationController::class)
        ->middlewareFor(['index', 'show'], 'can:series_translation.index')
        ->middlewareFor(['create', 'store'], 'can:series_translation.create')
        ->middlewareFor(['edit', 'update'], 'can:series_translation.update');
    Route::post('/series_translations/status', [SeriesTranslationController::class, 'StatusUpdate'])->middleware('can:series_translation.status')->name('series_translations.status');
    Route::post('/series_translations/delete', [SeriesTranslationController::class, 'delete'])->middleware('can:series_translation.delete')->name('series_translations.delete');

    Route::resource('topic_translations', TopicTranslationController::class)
        ->middlewareFor(['index', 'show'], 'can:topic_translation.index')
        ->middlewareFor(['create', 'store'], 'can:topic_translation.create')
        ->middlewareFor(['edit', 'update'], 'can:topic_translation.update');
    Route::post('/topic_translations/status', [TopicTranslationController::class, 'StatusUpdate'])->middleware('can:topic_translation.status')->name('topic_translations.status');
    Route::post('/topic_translations/delete', [TopicTranslationController::class, 'delete'])->middleware('can:topic_translation.delete')->name('topic_translations.delete');

    Route::resource('question_translations', QuestionTranslationController::class)
        ->middlewareFor(['index', 'show'], 'can:question_translation.index')
        ->middlewareFor(['create', 'store'], 'can:question_translation.create')
        ->middlewareFor(['edit', 'update'], 'can:question_translation.update');
    Route::post('/question_translations/status', [QuestionTranslationController::class, 'StatusUpdate'])->middleware('can:question_translation.status')->name('question_translations.status');
    Route::post('/question_translations/delete', [QuestionTranslationController::class, 'delete'])->middleware('can:question_translation.delete')->name('question_translations.delete');
});

// Admin Group Middleware
Route::middleware(['auth'])->prefix('admin')->group(function () {

    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');
});
Route::middleware(['guest'])->prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'AdminLogin'])->name('admin.login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/logout', [AdminController::class, 'AdminLogout'])->name('admin.logout');
});
// End Group Admin Middleware
