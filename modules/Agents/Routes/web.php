<?php

Route::group([
    'middleware' => ['web', 'impersonate', 'auth'],
    'namespace' => 'Modules\Agents\Http\Controllers',
], function () {
    Route::prefix('agent')->group(function () {
        Route::get('/list', 'Main@index')->name('agent.index');
        Route::get('/{agent}/edit', 'Main@edit')->name('agent.edit');
        Route::get('/create', 'Main@create')->name('agent.create');
        Route::post('/', 'Main@store')->name('agent.store');
        Route::put('/{agent}', 'Main@update')->name('agent.update');
        Route::get('/del/{agent}', 'Main@destroy')->name('agent.delete');
        Route::get('/loginas/{agent}', 'Main@loginas')->name('agent.loginas');

        // Horarios laborales del agente (Reloj Checador)
        Route::get('/{agent}/horarios', 'Main@getHorarios')->name('agent.horarios.get');
        Route::post('/{agent}/horarios', 'Main@saveHorarios')->name('agent.horarios.save');
    });

    Route::prefix('asistencias')->group(function () {
        // Kiosco Checador
        Route::get('/checador', 'AttendanceController@kiosco')->name('asistencias.kiosco');
        Route::post('/checador/punch', 'AttendanceController@punch')->name('asistencias.checador.punch');
        Route::post('/checador/regularize', 'AttendanceController@regularize')->name('asistencias.checador.regularize');
        Route::post('/checador/solicitud', 'AttendanceController@storeKioscoRequest')->name('asistencias.checador.solicitud');
        Route::post('/checador/mis-solicitudes', 'AttendanceController@kioscoMyRequests')->name('asistencias.checador.mis_solicitudes');
        Route::post('/checador/mis-solicitudes/cancelar', 'AttendanceController@cancelKioscoRequest')->name('asistencias.checador.cancelar_solicitud');
        Route::post('/checador/mi-semana', 'AttendanceController@kioscoMyWeek')->name('asistencias.checador.mi_semana');
        Route::get('/checador/hoy', 'AttendanceController@todayFeed')->name('asistencias.checador.hoy');

        // Monitor y Reporte Excel (solo Owner/Admin)
        Route::get('/', 'AttendanceController@index')->name('asistencias.index');
        Route::get('/export', 'AttendanceController@exportExcel')->name('asistencias.export');
        Route::delete('/logs/{id}', 'AttendanceController@destroyLog')->name('asistencias.logs.destroy');

        // Permisos, Vacaciones, Festivos e Incapacidades (Owner/Admin y Staff con permiso 'permisos')
        Route::get('/excepciones', 'AttendanceController@exceptionsIndex')->name('asistencias.excepciones.index');
        Route::post('/excepciones', 'AttendanceController@storeException')->name('asistencias.excepciones.store');
        Route::post('/excepciones/{id}/estatus', 'AttendanceController@changeExceptionStatus')->name('asistencias.excepciones.estatus');
        Route::delete('/excepciones/{id}', 'AttendanceController@destroyException')->name('asistencias.excepciones.destroy');
    });
});