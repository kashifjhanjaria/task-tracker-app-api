<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
        $middleware->alias([
        'verify.token' => \App\Http\Middleware\VerifyBearerToken::class,
    ]);
    // $middleware->validateCsrfTokens(['api/*']);
    })
    ->withExceptions(function (Exceptions $exceptions) {

    // 404 - route not found
    $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'status'  => 404,
                'message' => 'Endpoint not found.',
                'data'    => [],
            ], 404);
        }
    });

    // 401 - unauthorized
    $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'status'  => 401,
                'message' => 'Unauthorized. Invalid or missing token.',
                'data'    => [],
            ], 401);
        }
    });

    // 405 - method not allowed
    $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'status'  => 405,
                'message' => 'Method not allowed.',
                'data'    => [],
            ], 405);
        }
    });

    // 422 - validation error
    $exceptions->render(function (\Illuminate\Validation\ValidationException $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'status'  => 422,
                'message' => 'Validation failed.',
                'data'    => [],
                'errors'  => $e->errors(),
            ], 422);
        }
    });

    // 500 - server error
    $exceptions->render(function (\Exception $e, Request $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'status'  => 500,
                'message' => 'Server error.',
                'data'    => [],
                'error'   => $e->getMessage(),
            ], 500);
        }
    });

})->create();
