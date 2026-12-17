<?php

use App\Http\Controllers\Auth\MyWelcomeController;
use App\Http\Controllers\Auth\SocialController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\ConfigCampaniaController;
use App\Http\Controllers\CRUD\PostsController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\PlansController;
use Illuminate\Support\Facades\Route;
use Spatie\WelcomeNotification\WelcomesNewUsers;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rutas públicas
Route::get('/confirmar-cita/{token?}', [CitaController::class, 'confirmar'])->name('confirmar.cita');
Route::get('/', [FrontEndController::class, 'index'])->name('landing');
Route::get('/'.config('settings.url_route', 'company').'/{alias}', [FrontEndController::class, 'company'])->name('vendor');
Route::get('/notify/{type}/{id}/{message}', [CompaniesController::class, 'notify'])->name('company.notify');

Route::middleware('web', WelcomesNewUsers::class)->group(function () {
    Route::get('welcome/{user}', [MyWelcomeController::class, 'showWelcomeForm'])->name('welcome');
    Route::post('welcome/{user}', [MyWelcomeController::class, 'savePassword']);
});

// AUTH Social
Route::middleware('web')->group(function () {
    Route::get('/login/google', [SocialController::class, 'googleRedirectToProvider'])->name('google.login');
    Route::get('/login/google/redirect', [SocialController::class, 'googleHandleProviderCallback']);
    Route::get('/login/facebook', [SocialController::class, 'facebookRedirectToProvider'])->name('facebook.login');
    Route::get('/login/facebook/redirect', [SocialController::class, 'facebookHandleProviderCallback']);
});

// Rutas autenticadas (incluye suplantación de empresa)
Route::middleware(['web', 'auth', 'impersonate'])->group(function () {
    Route::get('/dashboard/{lang?}', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/home/{lang?}', [App\Http\Controllers\DashboardController::class, 'dashboard'])->name('home');

Route::get('/ai-handoff/pending', [\App\Http\Controllers\AiHandoffAlertController::class, 'pending'])->name('ai.handoff.pending');
Route::post('/ai-handoff/{alertId}/attend', [\App\Http\Controllers\AiHandoffAlertController::class, 'attend'])->name('ai.handoff.attend');

    // Módulos clínicos / citas / calendario
    Route::middleware('agent.menu:citas')->group(function () {
        Route::get('/doctores', function () {
            return view('appointments.doctores');
        })->name('doctores.index');

        Route::get('/doctor-servicios', function () {
            return view('appointments.doctor-servicios');
        })->name('doctor_servicios.index');

        Route::get('/dias-sin-cita', function () {
            return view('appointments.dias-sin-cita');
        })->name('dias_sin_cita.index');

        Route::get('calendario', [App\Http\Controllers\CalendarController::class, 'index'])->name('calendario.index');
        Route::get('calendario/data', [App\Http\Controllers\CalendarController::class, 'getAppointments'])->name('calendario.data');
        Route::post('calendario/toggle-asiste', [App\Http\Controllers\CalendarController::class, 'toggleAsiste'])->name('calendario.toggle-asiste');

        Route::get('appointments', [App\Http\Controllers\AppointmentsController::class, 'index'])->name('appointments.index');
        Route::get('appointments/create', [App\Http\Controllers\AppointmentsController::class, 'create'])->name('appointments.create');
        Route::get('appointments/{appointment}/edit', [App\Http\Controllers\AppointmentsController::class, 'edit'])->name('appointments.edit');

        Route::get('/campanias', [ConfigCampaniaController::class, 'index'])->name('campanias.index');
    });

    // Administración
    Route::name('admin.')->group(function () {
        Route::resource(config('settings.url_route_plural', 'companies'), 'App\Http\Controllers\CompaniesController', [
            'names' => [
                'index' => 'companies.index',
                'store' => 'companies.store',
                'edit' => 'companies.edit',
                'create' => 'companies.create',
                'destroy' => 'companies.destroy',
                'update' => 'companies.update',
                'show' => 'companies.show',
            ],
        ]);

        // Otras rutas de compañías
        Route::get('removecompany/{company}', [App\Http\Controllers\CompaniesController::class, 'remove'])->name('company.remove');
        Route::get('/company/{company}/activate', [App\Http\Controllers\CompaniesController::class, 'activateCompany'])->name('company.activate');
        Route::put('companies_app_update/{company}', [App\Http\Controllers\CompaniesController::class, 'updateApps'])->name('company.updateApps');
        Route::get('companies/loginas/{company}', [App\Http\Controllers\CompaniesController::class, 'loginas'])->name('companies.loginas');
        Route::get('stopimpersonate', [App\Http\Controllers\CompaniesController::class, 'stopImpersonate'])->name('companies.stopImpersonate');
        Route::get('/share', [App\Http\Controllers\CompaniesController::class, 'share'])->name('share');

        Route::resource('settings', 'App\Http\Controllers\SettingsController');

        // Landing page settings
        Route::get('landing', [App\Http\Controllers\SettingsController::class, 'landing'])->name('landing');
        Route::controller(PostsController::class)->prefix('landing')->name('landing.')->group(function () {
            Route::get('posts/{type}', 'index')->name('posts');
            Route::get('posts/{type}/create', 'create')->name('posts.create');
            Route::post('posts/{type}', 'store')->name('posts.store');
            Route::get('posts/edit/{post}', 'edit')->name('posts.edit');
            Route::put('posts/{post}', 'update')->name('posts.update');
            Route::get('posts/del/{post}', 'destroy')->name('posts.delete');
        });

        // Apps
        Route::get('apps', [App\Http\Controllers\AppsController::class, 'index'])->name('apps.index');
        Route::get('company_apps', [App\Http\Controllers\AppsController::class, 'companyApps'])->name('apps.company');
        Route::get('appremove/{alias}', [App\Http\Controllers\AppsController::class, 'remove'])->name('apps.remove');
        Route::post('apps', [App\Http\Controllers\AppsController::class, 'store'])->name('apps.store');
        Route::put('company_apps_update', [App\Http\Controllers\AppsController::class, 'updateApps'])->name('owner.updateApps');
        Route::get('apps/update_plugin_via_file', [App\Http\Controllers\AppsController::class, 'store'])->name('apps.update_plugin_via_file');
    });

    // Planes
    Route::resource('plans', PlansController::class);
    Route::controller(PlansController::class)->group(function () {
        Route::get('/plan', 'current')->name('plans.current');
        Route::post('/subscribe/plan', 'subscribe')->name('plans.subscribe');
        Route::get('/subscribe/cancel', 'cancelStripeSubscription')->name('plans.cancel');
        Route::get('/subscribe/plan3d/{plan}/{user}', 'subscribe3dStripe')->name('plans.subscribe_3d_stripe');
        Route::post('/subscribe/update', 'adminupdate')->name('update.plan');
    });
});