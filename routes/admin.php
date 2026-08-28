<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Backend\ImagePresetController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\UserRoleController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Route;

// Admin Group Middleware
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Admin Dashboard All Routes
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard', 'AdminDashboard')->name('admin.dashboard');
        // Admin User All Route
        Route::get('/all/admin', 'AllAdmin')->middleware('can:all.admin')->name('all.admin');
        Route::get('/user/ajax_load', 'Ajax_Load')->middleware('can:all.admin')->name('users.ajax_load');
       // Route::get('/all/users', 'AllUsers')->middleware('can:all.user')->name('all.users');
        Route::get('/add/admin', 'AddAdmin')->middleware('can:admin.create')->name('add.admin');
        Route::post('/store/admin', 'StoreAdmin')->middleware('can:admin.store')->name('store.admin');
        Route::get('/edit/admin/{id}', 'EditAdmin')->middleware('can:admin.edit')->name('edit.admin');
        Route::put('/update/admin/{id}', 'UpdateAdmin')->middleware('can:admin.update')->name('update.admin');
        Route::post('/delete/admin', 'DeleteAdmin')->middleware('can:admin.delete')->name('delete.admin');
    });

    // Image Preset All Routes
    Route::resource('image_preset', ImagePresetController::class)->middleware('can:image_preset.index, image_preset.create, image_preset.update');
    Route::post('/image_preset/status', [ImagePresetController::class, 'StatusUpdate'])->middleware('can:image_preset.status')->name('image_preset.status');
    Route::post('/image_preset/delete', [ImagePresetController::class, 'Delete'])->middleware('can:image_preset.delete')->name('image_preset.delete');

    // SMTP and Site Setting  All Route
    Route::controller(SettingController::class)->group(function () {
        Route::get('/site/setting', 'SiteSetting')->middleware('can:site.setting')->name('site.setting');
        Route::patch('/update/site/setting/{id}', 'UpdateSiteSetting')->name('update.site.setting');
        Route::get('/smtp/setting', 'SmtpSetting')->middleware('can:smtp.setting')->name('smtp.setting');
        Route::patch('/update/smpt/setting/{id}', 'UpdateSmtpSetting')->name('update.smpt.setting');
    });
    // Permission All Route
    Route::resource('permission', RoleController::class)->middleware('can:permission.index, permission.create, permission.update');
    Route::post('/permission/delete', [RoleController::class, 'Delete'])->middleware('permission.delete')->name('permission.delete');

    Route::resource('roles', UserRoleController::class)->middleware('can:role.index, role.create, role.update');
    Route::post('/roles/delete', [UserRoleController::class, 'Delete'])->middleware('can:role.delete')->name('roles.delete');

    Route::controller(RoleController::class)->group(function () {
        Route::get('/import/permission/ajax_load', 'Ajax_Data')->name('permission.ajax_load');
        Route::get('/import/permission', 'ImportPermission')->name('import.permission');
        Route::get('/export', 'Export')->name('export');
        Route::post('/import', 'Import')->name('import');
        Route::get('/add/roles/permission', 'AddRolesPermission')->middleware('can:role.create')->name('add.roles.permission');
        Route::post('/role/permission/store', 'RolePermissionStore')->middleware('can:role.create')->name('role.permission.store');
        Route::get('/all/roles/permission', 'AllRolesPermission')->middleware('can:role.index')->name('all.roles.permission');
        Route::get('/admin/edit/roles/{id}', 'AdminEditRoles')->middleware('can:role.edit')->name('admin.edit.roles');
        Route::patch('/admin/roles/update/{id}', 'AdminRolesUpdate')->middleware('can:role.edit')->name('admin.roles.update');
        Route::post('/admin/delete', 'AdminDeleteRoles')->middleware('can:role.delete')->name('admin.delete.roles');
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
