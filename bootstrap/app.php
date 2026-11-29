<?php

use App\Http\Middleware\CheckIsLogin;
use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'checkislogin' => CheckIsLogin::class,
            'checkrole'    => CheckRole::class,
        ]);

        // belum login lalu membuka halaman terproteksi -> ke halaman login + alert
        $middleware->redirectGuestsTo(function (Request $request) {
            $request->session()->flash('error', 'Silakan login terlebih dahulu.');
            return route('login');
        });

        // sudah login lalu membuka /login atau /register -> arahkan sesuai role
        $middleware->redirectUsersTo(function (Request $request) {
            return $request->user()?->canAccessAdmin()
                ? route('dashboard')
                : route('home');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
