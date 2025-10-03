<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminUserMiddleware;
use App\Http\Middleware\AdminMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
          then: function () {
              
            Route::middleware('web') 
                ->prefix('admin')
                ->name('admin.') 
                ->group(base_path('routes/admin.php'));
                
            Route::middleware('web') 
                ->prefix('admin_user')
                ->name('admin_user.') 
                ->group(base_path('routes/admin_user.php'));
                
            Route::middleware('api') 
                ->prefix('api')
                ->group(base_path('routes/api/auth.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        $middleware->alias([
            'admin_user_middleware' => AdminUserMiddleware::class,
            'admin_middleware' => AdminMiddleware::class,
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();