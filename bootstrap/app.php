<?php

use App\Http\Middleware\ForceJsonResponse;
use App\Http\Traits\ApiResponseTrait;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend:[
           ForceJsonResponse::class
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class, // Add Spatie role middleware
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (ValidationException $e, $request) : JsonResponse|null {
            if ($request->expectsJson()) {
                return response()->json([
                   'status'=>false,
                   'message'=>$e->getMessage(),
                   'data'=>null,
                   'errors'=>$e->errors(),
                   'error_code'=>1
                ],422);
            }
            return null;
        });
        $exceptions->render(function (QueryException $e,  $request) : JsonResponse|null {
            if ($request->expectsJson()) {
                return response()->json([
                    'status'=>false,
                    'message'=>'something happened wrong',
                    'data'=>null,
                    'error_code'=>2
                ],400);
            }
            return null;
        });
    })->create();
