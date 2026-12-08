<?php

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
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);

    // Pengguna yang sudah login lalu membuka /login atau /register
    // diarahkan ke halaman utama sesuai perannya (bukan ke /dashboard yang tidak ada).
    $middleware->redirectUsersTo(function (Request $request) {
        $user = $request->user();

        if ($user?->isAdmin()) {
            return route('admin.curation.index');
        }

        if ($user?->isBuyer()) {
            return route('auctions.index');
        }

        return route('seller.products.index');
    });
})
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
