<?php

use Illuminate\Support\Facades\Route;

$adminPath = config('admin.path', config('cms.path', 'ctrlpanel'));

Route::middleware(['web', 'auth', 'enforce-2fa', 'permission:partner-stories.view'])
    ->prefix("{$adminPath}/partner-stories")
    ->name('admin.partner-stories.')
    ->group(function () {
        Route::get('/', fn () => view('partner-stories::admin.index'))->name('index');
    });
