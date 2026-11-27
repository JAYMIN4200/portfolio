<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\DynamicSessionLifetime;
use App\Http\Middleware\TrackVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);

        $middleware->web(append: [
            TrackVisit::class,
            DynamicSessionLifetime::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

// On shared hosts the app can live in a subfolder of the document root while
// the compiled assets stay in the real web root. Point public_path() there so
// Vite's manifest and uploaded images are found from the same place.
$sharedPublicPath = dirname(dirname(__DIR__));
if (is_file($sharedPublicPath.'/build/manifest.json')) {
    $app->usePublicPath($sharedPublicPath);
}

return $app;
