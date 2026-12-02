<?php

use App\Support\PhpLimits;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'modulo' => \App\Http\Middleware\EnsureModuloDepartamento::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            $esRutaPublicaciones = $request->routeIs('publicaciones.store', 'publicaciones.update')
                || $request->is('perfil_admin/publicaciones')
                || $request->is('perfil_admin/publicaciones/*');

            if (!$esRutaPublicaciones) {
                return null;
            }

            $contentLength = (int) $request->server('CONTENT_LENGTH', 0);
            $postMax = PhpLimits::postMaxBytes();

            if ($contentLength <= 0 || $postMax <= 0 || $contentLength <= $postMax) {
                return null;
            }

            return redirect()->back()->withErrors([
                'archivos' => 'El envío pesa ' . PhpLimits::format($contentLength) . ' y el servidor acepta máximo ' . (ini_get('post_max_size') ?: 'desconocido') . ' por envío (post_max_size). Reduce el tamaño total de los archivos o solicita aumentar el límite. Vuelve a seleccionar los archivos.',
            ])->withInput();
        });
    })->create();
