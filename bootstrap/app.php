<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
 ->withRouting(
 web: __DIR__.'/../routes/web.php',
 )
 ->withMiddleware(function (Middleware $middleware) {
 $middleware->alias([
 'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
 'admin' => \App\Http\Middleware\AdminMiddleware::class,
 'staff' => \App\Http\Middleware\StaffMiddleware::class,
 ]);
 })
 ->withExceptions(function (Exceptions $exceptions) {
 //
 })->create();