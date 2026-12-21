<?php

use App\Http\Controllers\LdapUserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->post('/users/ldap-search', [LdapUserController::class, 'search'])
    ->middleware('throttle:30,1')->name('users.ldap-search');
