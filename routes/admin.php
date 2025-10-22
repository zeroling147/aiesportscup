<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Models\Livestream;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin as ADMIN;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\PolicyController;
use App\Http\Controllers\Admin\ChannelController;
use App\Http\Controllers\Admin\DepositController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\LivestreamController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ContentPageController;
use App\Http\Controllers\Admin\WithdrawRequestController;

Route::group(['as' => 'admin.', 'prefix' => 'admin', 'middleware' => ['web', 'auth','checkifInstalled']], function () {
    Route::get('/dashboard', [ADMIN\DashboardController::class, 'index'])->name('dashboard.index')->middleware('permission:view-dashboard');
    // Route::get('/get-dashboard', [ADMIN\DashboardController::class, 'getDashboardData'])->name('dashboard.data');
    // Route::get('/yearly-subscriptions', [ADMIN\DashboardController::class, 'yearlySubscriptions'])->name('dashboard.subscriptions');
    // Route::get('/plans-overview', [ADMIN\DashboardController::class, 'plansOverview'])->name('dashboard.plans-overview');

    // Website settings
    Route::resource('website-settings',Admin\AcnooWebSettingController::class);
    Route::prefix('games')->name('games.')->middleware('permission:view-games')->group(function () {
        Route::get('', [ADMIN\GameController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\GameController::class, 'list'])->name('list');
        Route::get('create', [ADMIN\GameController::class, 'create'])->name('create')->middleware('permission:add-games');
        Route::post('store', [ADMIN\GameController::class, 'store'])->name('store')->middleware('permission:add-games');
        Route::get('/{id}', [ADMIN\GameController::class, 'show'])->name('show')->middleware('permission:view-games');
        Route::get('edit/{id}', [ADMIN\GameController::class, 'edit'])->name('edit')->middleware('permission:edit-games');
        Route::post('update/{id}', [ADMIN\GameController::class, 'update'])->name('update')->middleware('permission:edit-games');
        Route::get('delete/{id}', [ADMIN\GameController::class, 'delete'])->name('delete')->middleware('permission:delete-games');;
        Route::get('reset-followers/{id}', [ADMIN\GameController::class, 'resetFollowers'])->name('reset-followers');
    });
    Route::prefix('banners')->name('banners.')->middleware('permission:view-banners')->group(function () {
        Route::get('', [ADMIN\BannerController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\BannerController::class, 'list'])->name('list');
        Route::get('create', [ADMIN\BannerController::class, 'create'])->name('create')->middleware('permission:add-banner');
        Route::post('store', [ADMIN\BannerController::class, 'store'])->name('store')->middleware('permission:add-banner');
        Route::post('update-order', [ADMIN\BannerController::class, 'updateOrder'])->name('update-order')->middleware('permission:edit-banner');
        Route::get('/{id}', [ADMIN\BannerController::class, 'edit'])->name('edit')->middleware('permission:edit-banner');
        Route::post('/{id}', [ADMIN\BannerController::class, 'update'])->name('update')->middleware('permission:edit-banner');
        Route::get('delete/{id}', [ADMIN\BannerController::class, 'delete'])->name('delete')->middleware('permission:delete-banner');
    });
    Route::prefix('tournaments')->name('tournaments.')->middleware('permission:view-tournament')->group(function () {
        Route::get('', [ADMIN\TournamentController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\TournamentController::class, 'list'])->name('list');
        Route::get('create', [ADMIN\TournamentController::class, 'create'])->name('create');
        Route::post('store', [ADMIN\TournamentController::class, 'store'])->name('store');
        Route::get('/{id}', [ADMIN\TournamentController::class, 'edit'])->name('edit')->middleware('permission:edit-tournament');
        Route::post('/{id}', [ADMIN\TournamentController::class, 'update'])->name('update')->middleware('permission:edit-tournament');
        Route::get('delete/{id}', [ADMIN\TournamentController::class, 'delete'])->name('delete')->middleware('permission:delete-tournament');
        Route::get('details/{id}', [ADMIN\TournamentController::class, 'show'])->name('show')->middleware('permission:view-tournament');
        Route::get('featured/{id}', [ADMIN\TournamentController::class, 'featured'])->name('featured');
        Route::get('bracket/{id}', [ADMIN\TournamentController::class, 'getBracketData'])->name('bracket')->middleware('permission:view-tournament');
    });
    Route::prefix('organizations')->name('organizations.')->middleware('permission:view-organization')->group(function () {
        Route::get('', [ADMIN\OrganizationController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\OrganizationController::class, 'list'])->name('list');
        Route::get('create', [ADMIN\OrganizationController::class, 'create'])->name('create');
        Route::post('store', [ADMIN\OrganizationController::class, 'store'])->name('store');
        Route::get('/{id}', [ADMIN\OrganizationController::class, 'edit'])->name('edit')->middleware('permission:edit-organization');
        Route::post('/{id}', [ADMIN\OrganizationController::class, 'update'])->name('update')->middleware('permission:edit-organization');
        Route::get('delete/{id}', [ADMIN\OrganizationController::class, 'delete'])->name('delete')->middleware('permission:delete-organization');
        Route::get('details/{id}', [ADMIN\OrganizationController::class, 'show'])->name('show')->middleware('permission:view-organization');
        Route::get('featured/{id}', [ADMIN\OrganizationController::class, 'featured'])->name('featured')->middleware('permission:feature-organization');
    });
    Route::prefix('teams')->name('teams.')->middleware('permission:view-teams')->group(function () {
        Route::get('', [ADMIN\TeamController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\TeamController::class, 'list'])->name('list');
        Route::get('create', [ADMIN\TeamController::class, 'create'])->name('create')->middleware('permission:add-team');
        Route::post('store', [ADMIN\TeamController::class, 'store'])->name('store')->middleware('permission:add-team');
        Route::get('/{id}', [ADMIN\TeamController::class, 'edit'])->name('edit')->middleware('permission:edit-team');
        Route::put('/{id}', [ADMIN\TeamController::class, 'update'])->name('update')->middleware('permission:edit-team');
        Route::get('delete/{id}', [ADMIN\TeamController::class, 'delete'])->name('delete')->middleware('permission:delete-team');
        Route::get('details/{id}', [ADMIN\TeamController::class, 'show'])->name('show')->middleware('permission:view-teams');
    });
    Route::prefix('users')->name('users.')->middleware('permission:view-users')->group(function () {
        Route::get('', [ADMIN\UserController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\UserController::class, 'list'])->name('list');
        Route::get('assign-roles/{id}',[ADMIN\UserController::class,'assignroles'])->name('assignroles')->middleware('permission:assign-role');
        Route::post('allow-roles/{id}',[ADMIN\UserController::class,'allowroles'])->name('allowroles')->middleware('permission:assign-role');

        Route::post('store', [ADMIN\UserController::class, 'store'])->name('store');
        Route::get('/{id}', [ADMIN\UserController::class, 'edit'])->name('edit')->middleware('permission:edit-user');
        Route::post('/{id}', [ADMIN\UserController::class, 'update'])->name('update')->middleware('permission:edit-user');
        Route::get('delete/{id}', [ADMIN\UserController::class, 'destroy'])->name('delete')->middleware('permission:delete-user');
    });
    Route::prefix('packages')->name('packages.')->middleware('permission:view-packages')->group(function () {
        Route::get('', [ADMIN\PackageController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\PackageController::class, 'list'])->name('list');
        Route::get('create', [ADMIN\PackageController::class, 'create'])->name('create')->middleware('permission:add-package');
        Route::post('store', [ADMIN\PackageController::class, 'store'])->name('store')->middleware('permission:add-package');
        Route::get('edit/{id}', [ADMIN\PackageController::class, 'edit'])->name('edit')->middleware('permission:edit-package');
        Route::post('/{id}', [ADMIN\PackageController::class, 'update'])->name('update')->middleware('permission:edit-package');
        Route::delete('delete/{id}', [ADMIN\PackageController::class, 'delete'])->name('delete')->middleware('permission:delete-package');
    });
    Route::prefix('withdraw-requests')->name('withdrawrequests.')->middleware('permission:view-withdraw-requests')->group(function () {
        Route::get('', [WithdrawRequestController::class, 'index'])->name('index');
        Route::get('list', [WithdrawRequestController::class, 'list'])->name('list');
        Route::get('view/{id}', [WithdrawRequestController::class, 'view'])->name('view');
        Route::post('action/{id}', [WithdrawRequestController::class, 'action'])->name('action');
    });
    Route::prefix('channels')->name('channels.')->middleware('permission:view-channel')->group(function () {
        Route::get('', [ChannelController::class, 'index'])->name('index');
        Route::get('list', [ChannelController::class, 'list'])->name('list');
        Route::get('view/{id}', [ChannelController::class, 'view'])->name('view');
    });
    Route::get('about', [ContentPageController::class, 'about'])->name('about');
    Route::post('about', [ContentPageController::class, 'aboutUpdate'])->name('about.update');
    Route::get('term-conditions', [ContentPageController::class, 'termConditions'])->name('termconditions');
    Route::post('term-conditions', [ContentPageController::class, 'termConditionsUpdate'])->name('termconditions.update');
    Route::get('privacy-policy', [ContentPageController::class, 'privacypolicy'])->name('privaypolicy');
    Route::post('privacy-policy', [ContentPageController::class, 'privaypolicyUpdate'])->name('privacypolicy.update');
    Route::get('cookie-policy', [ContentPageController::class, 'cookiepolicy'])->name('cookiepolicy');
    Route::post('cookie-policy', [ContentPageController::class, 'cookiepolicyUpdate'])->name('cookiepolicy.update');
    Route::get('data-deletion', [ContentPageController::class, 'dataDeletion'])->name('dataDeletion');
    Route::post('data-deletion', [ContentPageController::class, 'dataDeletionUpdate'])->name('dataDeletion.update');



    Route::prefix('deposits')->name('deposits.')->middleware('permission:view-deposits')->group(function () {
        Route::get('', [DepositController::class, 'index'])->name('index');
        Route::get('list', [DepositController::class, 'list'])->name('list');
        Route::get('view/{id}', [DepositController::class, 'view'])->name('view');
    });
    Route::prefix('live-streams')->name('livestreams.')->middleware('permission:view-livestream')->group(function () {
        Route::get('', [LivestreamController::class, 'index'])->name('index');
        Route::get('list', [LivestreamController::class, 'list'])->name('list');
        Route::get('view/{id}', [LivestreamController::class, 'view'])->name('view');
    });


    Route::resource('profiles', ADMIN\ProfileController::class)->only('index', 'update');
    Route::post('profiles/upload-photo', [ADMIN\ProfileController::class, 'uploadPhoto'])->name('profiles.upload-photo');
    
    // General Settings
    Route::get('subscription', [DashboardController::class,'subscription'])->name('subscription');
    Route::get('subscription/list', [DashboardController::class,'subscriptionList'])->name('subscription.list');

    Route::get('general-setting', [SettingController::class,'index'])->name('generalSetting');
    Route::post('update-setting', [SettingController::class,'updateSetting'])->name('updateSetting');
    
    // Logo & Favicon Settings
    Route::get('logo-setting', [SettingController::class,'logoSettings'])->name('logoSetting');
    Route::post('update-logos', [SettingController::class,'updateLogo'])->name('updateLogo');
    
    // Email Settings
    Route::get('email-setting', [SettingController::class,'emailSettings'])->name('emailSetting');
    Route::post('email-setting-update', [SettingController::class,'updateEmailSettings'])->name('updateEmailSetting');
    
    Route::post('test-email', [SettingController::class,'testEmail'])->name('settings.test.email');
    
    // SMS Settings
    Route::get('sms-setting', [SettingController::class,'smsSettings'])->name('smsSetting');
    Route::post('test-sms', [SettingController::class,'testSms'])->name('testSms');
    
    // Social Media Settings
    Route::get('social-setting', [SettingController::class,'socialSettings'])->name('socialSetting');
    
    // Payment Gateway Settings
    Route::get('payment-setting', [SettingController::class,'paymentSettings'])->name('paymentSetting');
    
    // Email Template Settings
    Route::get('email-template-setting', [SettingController::class,'emailTemplateSettings'])->name('emailTemplateSetting');
    Route::post('test-email-template', [SettingController::class,'testEmailTemplate'])->name('testEmailTemplate');
    Route::post('update-email-logo', [SettingController::class,'updateEmailLogo'])->name('updateEmailLogo');

    // Tournament Settings
    // Route::get('tournament-setting', [SettingController::class,'tournamentSettings'])->name('tournamentSetting');
    // Route::post('update-tournament-setting', [SettingController::class,'updateTournamentSetting'])->name('tournamentSetting.update');

    // Action Section Settings
    Route::get('action-section-setting', [SettingController::class,'actionSettings'])->name('actionSetting');
    Route::post('update-action-section-setting', [SettingController::class,'updateActionSetting'])->name('actionSetting.update');

    // Follow Us Section Settings  
    Route::get('follow-section-setting', [SettingController::class,'followSettings'])->name('followSetting');
    Route::post('update-follow-section-setting', [SettingController::class,'updateFollowSetting'])->name('followSetting.update');

    // Route::resource('subscription-reports', ADMIN\SubscriptionReport::class)->only('index');
    // Route::post('subscription-reports/filter', [ADMIN\SubscriptionReport::class, 'acnooFilter'])->name('subscription-reports.filter');
    // Route::post('subscription-reports/reject/{id}',[ADMIN\SubscriptionReport::class,'reject'])->name('subscription-reports.reject');
    // Route::post('subscription-reports/paid/{id}',[ADMIN\SubscriptionReport::class,'paid'])->name('subscription-reports.paid');

    // Roles & Permissions - using custom routes below instead of resource routes

    Route::prefix('notifications')->controller(ADMIN\NotificationController::class)->name('notifications.')->group(function () {
        Route::get('/', 'mtIndex')->name('index');
        Route::get('/{id}', 'mtView')->name('mtView');
        Route::get('view/all/', 'mtReadAll')->name('mtReadAll');
    });
    Route::prefix('partners')->name('partners.')->group(function () {
        Route::get('', [PartnerController::class, 'index'])->name('index');
        Route::post('store', [PartnerController::class, 'store'])->name('store');
        Route::post('delete/{id}', [PartnerController::class, 'delete'])->name('delete');
    });

    // Blog routes
    Route::prefix('blogs')->name('blogs.')->middleware('permission:view-blogs')->group(function () {
        Route::get('', [ADMIN\BlogController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\BlogController::class, 'list'])->name('list');
        Route::get('create', [ADMIN\BlogController::class, 'create'])->name('create')->middleware('permission:add-blog');
        Route::post('store', [ADMIN\BlogController::class, 'store'])->name('store')->middleware('permission:add-blog');
        Route::get('edit/{id}', [ADMIN\BlogController::class, 'edit'])->name('edit')->middleware('permission:edit-blog');
        Route::post('update/{id}', [ADMIN\BlogController::class, 'update'])->name('update')->middleware('permission:edit-blog');
        Route::get('delete/{id}', [ADMIN\BlogController::class, 'delete'])->name('delete')->middleware('permission:delete-blog');
    });
    
    // Course management routes
    Route::prefix('courses')->name('courses.')->middleware('permission:view-courses')->group(function () {
        Route::get('', [ADMIN\CourseController::class, 'index'])->name('index');
        Route::get('list', [ADMIN\CourseController::class, 'list'])->name('list');
        Route::get('create', [ADMIN\CourseController::class, 'create'])->name('create')->middleware('permission:add-course');
        Route::post('store', [ADMIN\CourseController::class, 'store'])->name('store')->middleware('permission:add-course');
        Route::get('edit/{id}', [ADMIN\CourseController::class, 'edit'])->name('edit')->middleware('permission:edit-courses');
        Route::post('update/{id}', [ADMIN\CourseController::class, 'update'])->name('update')->middleware('permission:edit-courses');
        Route::get('delete/{id}', [ADMIN\CourseController::class, 'delete'])->name('delete')->middleware('permission:delete-courses');
        
        // Course enrollment management routes
        Route::get('enrollments', [ADMIN\CourseController::class, 'enrollments'])->name('enrollments');
        Route::get('enrollments/list', [ADMIN\CourseController::class, 'enrollmentsList'])->name('enrollments.list');
        Route::get('enrollments/{id}/details', [ADMIN\CourseController::class, 'enrollmentDetails'])->name('enrollments.details');
        Route::post('enrollments/{id}/status', [ADMIN\CourseController::class, 'updateEnrollmentStatus'])->name('enrollments.status')->middleware('permission:edit-courses');
        Route::get('{courseId}/students', [ADMIN\CourseController::class, 'courseStudents'])->name('students');
        
        // Course students management routes
        Route::get('{courseId}/students/manage', [ADMIN\CourseController::class, 'manageStudents'])->name('students.manage')->middleware('permission:view-courses');
        Route::get('{courseId}/available-users', [ADMIN\CourseController::class, 'getAvailableUsers'])->name('students.available-users')->middleware('permission:view-courses');
        Route::post('{courseId}/students/add', [ADMIN\CourseController::class, 'addStudent'])->name('students.add')->middleware('permission:edit-courses');
        Route::put('enrollments/{enrollmentId}/update', [ADMIN\CourseController::class, 'updateStudent'])->name('students.update')->middleware('permission:edit-courses');
        Route::delete('enrollments/{enrollmentId}/remove', [ADMIN\CourseController::class, 'removeStudent'])->name('students.remove')->middleware('permission:delete-courses');
    });
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('',[RoleController::class,'index'])->name('index');
        Route::get('create',[RoleController::class,'create'])->name('create')->middleware('permission:add-role');
        Route::post('store',[RoleController::class,'store'])->name('store')->middleware('permission:add-role');
        Route::get('edit/{id}',[RoleController::class,'edit'])->name('edit')->middleware('permission:edit-role');
        Route::put('update/{id}',[RoleController::class,'update'])->name('update')->middleware('permission:edit-role');
        // Route::post('delete/{id}',[RoleController::class,'delete'])->name('delete')->middleware('permission:delete-role');
        Route::get('assign-permission/{id}',[RoleController::class,'assignpermission'])->name('assignpermission')->middleware('permission:assign-permission');
        Route::post('allowpermission/{id}', [RoleController::class, 'allowpermissions'])->name('allowpermissions')->middleware('permission:assign-permission');;
    });
    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('',[PermissionController::class,'index'])->name('index');
        Route::get('create',[PermissionController::class,'create'])->name('create');
        Route::post('store',[PermissionController::class,'store'])->name('store');
        Route::get('edit/{id}',[PermissionController::class,'edit'])->name('edit');
        Route::put('update/{id}',[PermissionController::class,'update'])->name('update');
        Route::post('delete/{id}',[PermissionController::class,'delete'])->name('delete');
    });

    // Pages routes
    Route::prefix('pages')->name('pages.')->group(function () {
        Route::get('', [ADMIN\PageController::class, 'index'])->name('index');
        Route::get('create', [ADMIN\PageController::class, 'create'])->name('create');
        Route::post('', [ADMIN\PageController::class, 'store'])->name('store');
        Route::get('{page}', [ADMIN\PageController::class, 'show'])->name('show');
        Route::get('edit/{id}', [ADMIN\PageController::class, 'edit'])->name('edit');
        Route::put('{page}', [ADMIN\PageController::class, 'update'])->name('update');
        // Route::delete('{page}', [ADMIN\PageController::class, 'destroy'])->name('destroy');
        Route::post('update-order', [ADMIN\PageController::class, 'updateOrder'])->name('updateOrder');
    });
    Route::post('/upload', [ADMIN\PageController::class, 'uploadImage'])->name('upload');
});
