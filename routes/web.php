<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\WizardController;
use App\Http\Controllers\Student\SurveyController;

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Route simple pour la page d'accueil (sans multilingue pour tester)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Dashboard - Redirection automatique selon le rôle
Route::get('/dashboard', function () {
    if (auth()->user()->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('student.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Routes de profil
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes d'authentification
require __DIR__.'/auth.php';

// Routes multilingues (séparées)
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {
    Route::get('/home', function () {
        return view('welcome');
    })->name('home');
    
    Route::get('/dashboard-multi', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard.multi');
});

// Route de changement de langue
Route::get('language/{locale}', function ($locale) {
    $available = ['en', 'fr', 'ar'];
    if (in_array($locale, $available)) {
        session()->put('locale', $locale);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('language.switch');

// =============================================
// ROUTES ÉTUDIANT
// =============================================
Route::middleware(['auth', 'verified', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/wizard/step1', [WizardController::class, 'step1'])->name('wizard.step1');
    Route::post('/wizard/step1', [WizardController::class, 'postStep1'])->name('wizard.postStep1');
    Route::get('/wizard/step2', [WizardController::class, 'step2'])->name('wizard.step2');
    Route::post('/wizard/step2', [WizardController::class, 'postStep2'])->name('wizard.postStep2');
    Route::get('/wizard/step3', [WizardController::class, 'step3'])->name('wizard.step3');
    Route::post('/wizard/step3', [WizardController::class, 'postStep3'])->name('wizard.postStep3');
    Route::get('/wizard/step4', [WizardController::class, 'step4'])->name('wizard.step4');
    Route::get('/wizard/complete', [WizardController::class, 'complete'])->name('wizard.complete');
    Route::get('/survey/start', [SurveyController::class, 'start'])->name('survey.start');
    Route::get('/survey/question/{index}', [SurveyController::class, 'showQuestion'])->name('survey.question');
    Route::post('/survey/save/{index}', [SurveyController::class, 'saveAnswer'])->name('survey.save');
    Route::get('/survey/complete', [SurveyController::class, 'complete'])->name('survey.complete');
    Route::get('/report/generate', [App\Http\Controllers\Student\ReportController::class, 'generate'])->name('report.generate');
    Route::get('/report/pending/{id}', [App\Http\Controllers\Student\ReportController::class, 'pending'])->name('report.pending');
    Route::get('/report/check-status/{id}', [App\Http\Controllers\Student\ReportController::class, 'checkStatus'])->name('report.check-status');
    Route::get('/report/show/{id}', [App\Http\Controllers\Student\ReportController::class, 'show'])->name('report.show');
    Route::get('/report/history', [App\Http\Controllers\Student\ReportController::class, 'history'])->name('report.history');
});

// =============================================
// ROUTES 2FA (HORS GROUPE ADMIN - sans middleware 2fa)
// =============================================
Route::get('/admin/2fa/verify', [App\Http\Controllers\Admin\SecurityController::class, 'twoFactorVerifyForm'])->name('admin.2fa.verify');
Route::post('/admin/2fa/verify', [App\Http\Controllers\Admin\SecurityController::class, 'twoFactorVerify'])->name('admin.2fa.verify.post');

// =============================================
// ROUTES ADMIN
// =============================================
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Gestion des utilisateurs
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/export', [App\Http\Controllers\Admin\UserController::class, 'export'])->name('users.export');
    Route::get('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::post('/users/{id}/ban', [App\Http\Controllers\Admin\UserController::class, 'ban'])->name('users.ban');
    Route::post('/users/{id}/activate', [App\Http\Controllers\Admin\UserController::class, 'activate'])->name('users.activate');
    Route::delete('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Gestion du questionnaire
    Route::prefix('survey')->name('survey.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SurveyController::class, 'index'])->name('index');
        Route::get('/export', [App\Http\Controllers\Admin\SurveyController::class, 'export'])->name('export');
        Route::get('/create', [App\Http\Controllers\Admin\SurveyController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\SurveyController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\Admin\SurveyController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [App\Http\Controllers\Admin\SurveyController::class, 'edit'])->name('edit');
        Route::put('/{id}', [App\Http\Controllers\Admin\SurveyController::class, 'update'])->name('update');
        Route::delete('/{id}', [App\Http\Controllers\Admin\SurveyController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/toggle', [App\Http\Controllers\Admin\SurveyController::class, 'toggle'])->name('toggle');
        Route::post('/{id}/update-weight', [App\Http\Controllers\Admin\SurveyController::class, 'updateWeight'])->name('update-weight');
        Route::post('/reorder', [App\Http\Controllers\Admin\SurveyController::class, 'reorder'])->name('reorder');
    });

    // Gestion académique
    Route::prefix('academic')->name('academic.')->group(function () {
        Route::get('/grades', [App\Http\Controllers\Admin\AcademicController::class, 'gradesIndex'])->name('grades');
        Route::get('/grades/create', [App\Http\Controllers\Admin\AcademicController::class, 'gradesCreate'])->name('grades.create');
        Route::post('/grades', [App\Http\Controllers\Admin\AcademicController::class, 'gradesStore'])->name('grades.store');
        Route::get('/grades/{id}/edit', [App\Http\Controllers\Admin\AcademicController::class, 'gradesEdit'])->name('grades.edit');
        Route::put('/grades/{id}', [App\Http\Controllers\Admin\AcademicController::class, 'gradesUpdate'])->name('grades.update');
        Route::delete('/grades/{id}', [App\Http\Controllers\Admin\AcademicController::class, 'gradesDestroy'])->name('grades.destroy');
        Route::post('/grades/{id}/toggle', [App\Http\Controllers\Admin\AcademicController::class, 'gradesToggle'])->name('grades.toggle');
        
        Route::get('/streams', [App\Http\Controllers\Admin\AcademicController::class, 'streamsIndex'])->name('streams');
        Route::get('/streams/create', [App\Http\Controllers\Admin\AcademicController::class, 'streamsCreate'])->name('streams.create');
        Route::post('/streams', [App\Http\Controllers\Admin\AcademicController::class, 'streamsStore'])->name('streams.store');
        Route::get('/streams/{id}/edit', [App\Http\Controllers\Admin\AcademicController::class, 'streamsEdit'])->name('streams.edit');
        Route::put('/streams/{id}', [App\Http\Controllers\Admin\AcademicController::class, 'streamsUpdate'])->name('streams.update');
        Route::delete('/streams/{id}', [App\Http\Controllers\Admin\AcademicController::class, 'streamsDestroy'])->name('streams.destroy');
        Route::post('/streams/{id}/toggle', [App\Http\Controllers\Admin\AcademicController::class, 'streamsToggle'])->name('streams.toggle');
        Route::get('/streams/{id}/subjects', [App\Http\Controllers\Admin\AcademicController::class, 'streamSubjects'])->name('stream-subjects');
        Route::post('/streams/{id}/subjects', [App\Http\Controllers\Admin\AcademicController::class, 'assignSubjects'])->name('streams.assign-subjects');
        
        Route::get('/subjects', [App\Http\Controllers\Admin\AcademicController::class, 'subjectsIndex'])->name('subjects');
        Route::get('/subjects/create', [App\Http\Controllers\Admin\AcademicController::class, 'subjectsCreate'])->name('subjects.create');
        Route::post('/subjects', [App\Http\Controllers\Admin\AcademicController::class, 'subjectsStore'])->name('subjects.store');
        Route::get('/subjects/{id}/edit', [App\Http\Controllers\Admin\AcademicController::class, 'subjectsEdit'])->name('subjects.edit');
        Route::put('/subjects/{id}', [App\Http\Controllers\Admin\AcademicController::class, 'subjectsUpdate'])->name('subjects.update');
        Route::delete('/subjects/{id}', [App\Http\Controllers\Admin\AcademicController::class, 'subjectsDestroy'])->name('subjects.destroy');
        Route::post('/subjects/{id}/toggle', [App\Http\Controllers\Admin\AcademicController::class, 'subjectsToggle'])->name('subjects.toggle');
    });

    // Analytics
    Route::get('/analytics', [App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/export-pdf', [App\Http\Controllers\Admin\AnalyticsController::class, 'exportPdf'])->name('analytics.export-pdf');
    Route::get('/analytics/export-excel', [App\Http\Controllers\Admin\AnalyticsController::class, 'exportExcel'])->name('analytics.export-excel');

    // Monétisation
    Route::prefix('monetization')->name('monetization.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\MonetizationController::class, 'index'])->name('index');
        Route::get('/pricing', [App\Http\Controllers\Admin\MonetizationController::class, 'pricing'])->name('pricing');
        Route::post('/pricing', [App\Http\Controllers\Admin\MonetizationController::class, 'updatePricing'])->name('pricing.update');
        Route::get('/coupons', [App\Http\Controllers\Admin\MonetizationController::class, 'coupons'])->name('coupons');
        Route::get('/coupons/create', [App\Http\Controllers\Admin\MonetizationController::class, 'couponsCreate'])->name('coupons-create');
        Route::post('/coupons', [App\Http\Controllers\Admin\MonetizationController::class, 'couponsStore'])->name('coupons-store');
        Route::get('/coupons/{id}/edit', [App\Http\Controllers\Admin\MonetizationController::class, 'couponsEdit'])->name('coupons-edit');
        Route::put('/coupons/{id}', [App\Http\Controllers\Admin\MonetizationController::class, 'couponsUpdate'])->name('coupons-update');
        Route::delete('/coupons/{id}', [App\Http\Controllers\Admin\MonetizationController::class, 'couponsDelete'])->name('coupons-delete');
        Route::post('/coupons/{id}/toggle', [App\Http\Controllers\Admin\MonetizationController::class, 'couponsToggle'])->name('coupons-toggle');
        Route::get('/affiliates', [App\Http\Controllers\Admin\MonetizationController::class, 'affiliates'])->name('affiliates');
        Route::get('/affiliates/create', [App\Http\Controllers\Admin\MonetizationController::class, 'affiliatesCreate'])->name('affiliates-create');
        Route::post('/affiliates', [App\Http\Controllers\Admin\MonetizationController::class, 'affiliatesStore'])->name('affiliates-store');
        Route::get('/affiliates/{id}/edit', [App\Http\Controllers\Admin\MonetizationController::class, 'affiliatesEdit'])->name('affiliates-edit');
        Route::put('/affiliates/{id}', [App\Http\Controllers\Admin\MonetizationController::class, 'affiliatesUpdate'])->name('affiliates-update');
        Route::delete('/affiliates/{id}', [App\Http\Controllers\Admin\MonetizationController::class, 'affiliatesDelete'])->name('affiliates-delete');
        Route::get('/payments', [App\Http\Controllers\Admin\MonetizationController::class, 'payments'])->name('payments');
        Route::post('/payments/methods', [App\Http\Controllers\Admin\MonetizationController::class, 'paymentMethodsUpdate'])->name('payment-methods-update');
        Route::get('/transactions', [App\Http\Controllers\Admin\MonetizationController::class, 'transactions'])->name('transactions');
        Route::get('/transactions/{id}', [App\Http\Controllers\Admin\MonetizationController::class, 'transactionShow'])->name('transaction-show');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\NotificationController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\NotificationController::class, 'store'])->name('store');
        Route::get('/{id}', [App\Http\Controllers\Admin\NotificationController::class, 'show'])->name('show');
        Route::delete('/{id}', [App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('destroy');
        Route::get('/templates', [App\Http\Controllers\Admin\NotificationController::class, 'templates'])->name('templates');
        Route::get('/templates/create', [App\Http\Controllers\Admin\NotificationController::class, 'templatesCreate'])->name('templates-create');
        Route::post('/templates', [App\Http\Controllers\Admin\NotificationController::class, 'templatesStore'])->name('templates-store');
        Route::get('/templates/{id}/edit', [App\Http\Controllers\Admin\NotificationController::class, 'templatesEdit'])->name('templates-edit');
        Route::put('/templates/{id}', [App\Http\Controllers\Admin\NotificationController::class, 'templatesUpdate'])->name('templates-update');
        Route::delete('/templates/{id}', [App\Http\Controllers\Admin\NotificationController::class, 'templatesDelete'])->name('templates-delete');
        Route::get('/providers', [App\Http\Controllers\Admin\NotificationController::class, 'providers'])->name('providers');
        Route::post('/providers', [App\Http\Controllers\Admin\NotificationController::class, 'providersUpdate'])->name('providers-update');
        Route::get('/logs', [App\Http\Controllers\Admin\NotificationController::class, 'logs'])->name('logs');
    });

    // Security
    Route::prefix('security')->name('security.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\SecurityController::class, 'index'])->name('index');
        Route::get('/2fa/setup', [App\Http\Controllers\Admin\SecurityController::class, 'twoFactorSetup'])->name('2fa.setup');
        Route::post('/2fa/disable', [App\Http\Controllers\Admin\SecurityController::class, 'twoFactorDisable'])->name('2fa.disable');
        Route::get('/ip-allowlist', [App\Http\Controllers\Admin\SecurityController::class, 'ipAllowlist'])->name('ip-allowlist');
        Route::post('/ip-allowlist', [App\Http\Controllers\Admin\SecurityController::class, 'ipAllowlistUpdate'])->name('ip-allowlist.update');
        Route::get('/roles', [App\Http\Controllers\Admin\SecurityController::class, 'roles'])->name('roles');
        Route::post('/roles', [App\Http\Controllers\Admin\SecurityController::class, 'rolesStore'])->name('roles.store');
        Route::put('/roles/{id}', [App\Http\Controllers\Admin\SecurityController::class, 'rolesUpdate'])->name('roles.update');
        Route::delete('/roles/{id}', [App\Http\Controllers\Admin\SecurityController::class, 'rolesDelete'])->name('roles.delete');
        Route::get('/audit-logs', [App\Http\Controllers\Admin\SecurityController::class, 'auditLogs'])->name('audit-logs');
        Route::get('/audit-logs/{id}', [App\Http\Controllers\Admin\SecurityController::class, 'auditLogShow'])->name('audit-log.show');
        Route::get('/session', [App\Http\Controllers\Admin\SecurityController::class, 'sessionSettings'])->name('session');
        Route::post('/session', [App\Http\Controllers\Admin\SecurityController::class, 'sessionSettingsUpdate'])->name('session.update');
        Route::get('/login-attempts', [App\Http\Controllers\Admin\SecurityController::class, 'loginAttempts'])->name('login-attempts');
    });
});

// =============================================
// ROUTES 2FA (HORS GROUPE ADMIN - suite)
// =============================================
Route::get('/admin/2fa/verify-form', [App\Http\Controllers\Admin\SecurityController::class, 'twoFactorVerifyForm'])->name('admin.2fa.verify');
Route::post('/admin/2fa/verify', [App\Http\Controllers\Admin\SecurityController::class, 'twoFactorVerify'])->name('admin.2fa.verify.post');
Route::post('/admin/2fa/disable', [App\Http\Controllers\Admin\SecurityController::class, 'twoFactorDisable'])->name('admin.2fa.disable');