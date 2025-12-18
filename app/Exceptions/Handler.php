<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Database\Eloquent\ModelNotFoundException;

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
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $exception)
    {
        // If the request expects JSON (API), return JSON response
        if ($request->expectsJson() || $request->is('api/*')) {
            // Handle model not found exceptions
            if ($exception instanceof ModelNotFoundException) {
                return response()->json([
                    'message' => 'العنصر المطلوب غير موجود'
                ], 404);
            }
            // Handle validation exceptions
            if ($exception instanceof \Illuminate\Validation\ValidationException) {
                return response()->json([
                    'message' => 'Validation Error',
                    'errors' => $exception->errors(),
                ], 422);
            }
            // Handle authentication exceptions
            if ($exception instanceof \Illuminate\Auth\AuthenticationException) {
                return response()->json([
                    'message' => 'Unauthenticated',
                ], 401);
            }
            // Handle authorization exceptions
            if ($exception instanceof \Illuminate\Auth\Access\AuthorizationException) {
                return response()->json([
                    'message' => 'لا يمكن تنفيذ هذه العملية. قد يكون الحجز تم علاجه أو ملغي بالفعل أو ليس لديك الصلاحية.'
                ], 403);
            }
            // Handle not found exceptions
            if ($exception instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                return response()->json([
                    'message' => 'Not Found',
                ], 404);
            }
            // Handle all other exceptions
            $status = 500;
            if ($exception instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                $status = $exception->getStatusCode();
            }
            return response()->json([
                'message' => $exception->getMessage(),
            ], $status);
        }
        // Default to parent for non-API requests
        return parent::render($request, $exception);
    }


    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }
        // في حالة الويب فقط
        return redirect()->guest(route('login'));
    }
}
