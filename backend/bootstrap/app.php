<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web:__DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            //Pemberian alias untuk middleware yang dibuat sendiri, agar bisa diakses di route/web.php dengan nama alias
            'IsAuthN' => \App\Http\Middleware\IsAuthN::class,
        ]);

        // Pengecualian CSRF untuk route tertentu, karen auntuk pengetesan MOCK Pada Controller Method Post 
        $middleware->validateCsrfTokens(except: [
            //Pengecualian CSRF agar bisa ditest MOCK di Postman, karena CSRF Token tidak bisa diakses di Postman, jadi perlu pengecualian untuk route tertentu
            'register',
            'login',
            'Laporan',
            'Laporan/*',
            'berita',
            'berita/*'
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
    
