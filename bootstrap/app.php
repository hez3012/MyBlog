<?php

use App\Exceptions\MyBlogApiException;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $error, Request $request) {
            if ($error instanceof MyBlogApiException) {
                return $error->render();
            }

            if (! $request->is('ui-api/*')) {
                return null;
            }

            $status = 500;
            $code = 'INTERNAL_ERROR';
            $message = 'MyBlog could not complete that action. Please try again.';
            $fields = [];

            if ($error instanceof ValidationException) {
                $status = 400;
                $code = 'VALIDATION_ERROR';
                $message = 'Please correct the highlighted fields.';

                foreach ($error->errors() as $field => $messages) {
                    $fields[$field] = $messages[0];
                }
            } elseif ($error instanceof TokenMismatchException) {
                $status = 419;
                $code = 'SESSION_EXPIRED';
                $message = 'This page has expired. Refresh it and try again.';
            } elseif ($error instanceof NotFoundHttpException) {
                $status = 404;
                $code = 'NOT_FOUND';
                $message = 'The requested item was not found.';
            } elseif ($error instanceof MethodNotAllowedHttpException) {
                $status = 405;
                $code = 'METHOD_NOT_ALLOWED';
                $message = 'That action is not available here.';
            } elseif ($error instanceof HttpExceptionInterface) {
                $status = $error->getStatusCode();
                $code = match ($status) {
                    419 => 'SESSION_EXPIRED',
                    503 => 'SERVICE_UNAVAILABLE',
                    default => 'HTTP_ERROR',
                };
                $message = match ($status) {
                    419 => 'This page has expired. Refresh it and try again.',
                    503 => 'MyBlog is temporarily unavailable. Please wait a moment and try again.',
                    default => 'The request could not be completed. Please try again.',
                };
            }

            return response()->json([
                'error' => [
                    'code' => $code,
                    'message' => $message,
                    'fields' => empty($fields) ? (object) [] : $fields,
                ],
            ], $status);
        });

        $exceptions->respond(function (Response $response) {
            $status = $response->getStatusCode();
            $request = request();

            if (
                $status < 400
                || $request->is('ui-api/*')
                || $request->expectsJson()
                || view()->exists("errors.{$status}")
            ) {
                return $response;
            }

            $clientError = $status < 500;

            return response()->view('errors.generic', [
                'status' => $status,
                'title' => $clientError ? 'Request not completed' : 'Something went wrong',
                'message' => $clientError
                    ? 'That request could not be completed. Please return to MyBlog and try again.'
                    : 'MyBlog could not complete that action. Please try again.',
            ], $status);
        });
    })->create();
