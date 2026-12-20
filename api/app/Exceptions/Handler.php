<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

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
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Always answer an unauthenticated API request with JSON 401.
     *
     * The default implementation redirects to route('login') for non-JSON
     * requests, which does not exist in this API and turned an expired /
     * blacklisted token (after logout) into a 500 error page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Auth\AuthenticationException  $exceptions
     * @return \Illuminate\Http\JsonResponse
     */
    protected function unauthenticated($request, AuthenticationException $exceptions)
    {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated.',
            'error'   => 'session_expired',
        ], 401);
    }
}
