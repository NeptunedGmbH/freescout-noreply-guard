<?php

Route::group(['middleware' => 'web', 'prefix' => \Helper::getSubdirectory()], function () {
    Route::post('/noreply-guard/toggle/{id}', [
        'uses' => '\Modules\NoreplyGuard\Http\Controllers\NoreplyGuardController@toggle',
        'middleware' => ['auth', 'roles'],
        'roles' => ['user', 'admin'],
    ])->name('noreplyguard.toggle');

    Route::post('/noreply-guard/add', [
        'uses' => '\Modules\NoreplyGuard\Http\Controllers\NoreplyGuardController@add',
        'middleware' => ['auth', 'roles'],
        'roles' => ['admin'],
    ])->name('noreplyguard.add');

    Route::post('/noreply-guard/remove', [
        'uses' => '\Modules\NoreplyGuard\Http\Controllers\NoreplyGuardController@remove',
        'middleware' => ['auth', 'roles'],
        'roles' => ['admin'],
    ])->name('noreplyguard.remove');

    Route::post('/noreply-guard/subject', [
        'uses' => '\Modules\NoreplyGuard\Http\Controllers\NoreplyGuardController@addSubject',
        'middleware' => ['auth', 'roles'],
        'roles' => ['admin'],
    ])->name('noreplyguard.subject.add');

    Route::post('/noreply-guard/subject/remove', [
        'uses' => '\Modules\NoreplyGuard\Http\Controllers\NoreplyGuardController@removeSubject',
        'middleware' => ['auth', 'roles'],
        'roles' => ['admin'],
    ])->name('noreplyguard.subject.remove');
});
