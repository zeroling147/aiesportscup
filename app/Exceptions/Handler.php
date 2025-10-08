<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register()
    {
        $this->renderable(function (AuthenticationException $e, $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'status' => 409,
                    'message' => 'Invalid Access token'
                ], 409);
            }
        });
    }
    public function render($request, Throwable $exception)
    {
        // 记录所有异常到日志
        \Log::error('Exception occurred: ' . $exception->getMessage(), [
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'request_url' => $request->url(),
            'request_method' => $request->method(),
            'request_data' => $request->all()
        ]);
        
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
                'error_code' => $exception->getCode() ?: 500
            ], 500);
        }

        return parent::render($request, $exception);
    }
}
