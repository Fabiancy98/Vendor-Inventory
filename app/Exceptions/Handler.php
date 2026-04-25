<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->renderable(function (UnauthorizedHttpException $e, Request $request) {
            if ($e->getPrevious() instanceof TokenInvalidException) {
                return response()->json(['error' => 'Token is invalid'], 401);
            }

            if ($e->getPrevious() instanceof TokenExpiredException) {
                return response()->json(['error' => 'Token has expired'], 401);
            }

            return response()->json(['error' => 'Unauthorized'], 401);
        });

        $this->renderable(function (\Illuminate\Auth\AuthenticationException $e, Request $request) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        });

        $this->renderable(function (\Illuminate\Auth\Access\AuthorizationException $e, Request $request) {
            return response()->json(['error' => $e->getMessage()], 403);
        });

        $this->renderable(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, Request $request) {
            return response()->json(['error' => 'Resource not found'], 404);
        });

        $this->renderable(function (\Illuminate\Validation\ValidationException $e, Request $request) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        });
    }
}
