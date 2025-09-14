<?php

use App\Http\Middleware\CheckIfAdmin;
use App\Http\Middleware\CheckIsAdmin;
use App\Http\Middleware\CheckPaidUser;
use App\Http\Middleware\SetUserLanguage;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;




return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('check_user_paid', [
            CheckPaidUser::class
        ]);

        $middleware->appendToGroup('check_is_admin', [
            CheckIsAdmin::class
        ]);

        $middleware->appendToGroup('check_if_admin', [
            CheckIfAdmin::class
        ]);

        $middleware->appendToGroup('set_user_language', [
            SetUserLanguage::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
