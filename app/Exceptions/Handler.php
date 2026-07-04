<?php

namespace App\Exceptions;


use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Response;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Log;
use Exception;
use Throwable;

class Handler extends ExceptionHandler
{
    use ApiResponseTrait;
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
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
    public function render($request, Throwable $exception)
    {
       // check for auth exceptions from /api endpoints
        if ($exception instanceof AuthorizationException && $request->is('api/*')) {

            $message= 'You are not authorized to perform this action.';

                return $this->errorResponse($message,Response::HTTP_FORBIDDEN,[]);



        }
        if ($exception instanceof InsufficientStockException && $request->is('api/*')) {
            return $this->errorResponse(
                $exception->getMessage(),
                Response::HTTP_UNPROCESSABLE_ENTITY,
                []
            );
        }
        // check for other types of exceptions from /api endpoints
        if($exception instanceof Exception && $request->is('api/*'))  {

            Log::error('General Exception ', [
                'exception' => $exception,
            ]);
            $message = 'Something went wrong please reach out to the admin';
            return $this->errorResponse($message, Response::HTTP_INTERNAL_SERVER_ERROR, []);
        }

             return parent::render($request, $exception);
    }

}
