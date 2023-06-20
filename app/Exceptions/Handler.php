<?php

namespace App\Exceptions;

use App\Http\Responses\InertiaError;
use App\Nodifi\Salesforce\SalesforceException;
use CloudCreativity\LaravelJsonApi\Exceptions\HandlesErrors;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Neomerx\JsonApi\Exceptions\JsonApiException;
use Throwable;

class Handler extends ExceptionHandler
{
    use HandlesErrors;

    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        JsonApiException::class,
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @return void
     */
    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function render($request, Throwable $exception)
    {
        if ($request->isPrecognitive()) {
            return parent::render($request, $exception);
        }

        if (config('app.env') === 'production') {
            if ($this->isJsonApi($request, $exception)) {
                return $this->renderJsonApi($request, $exception);
            }

            // Render a pretty error using inertia for tenant routes.
            if (tenancy()->initialized) {
                return InertiaError::make(
                    parent::render($request, $exception)
                )->toResponse($request);
            }
        }

        if ($exception instanceof ValidationException && $request->wantsJson()) {
            return $this->renderJsonValidationException($exception);
        }

        return parent::render($request, $exception);
    }

    protected function prepareException(Throwable $e): Throwable
    {
        return match (true) {
            $e instanceof JsonApiException => $this->prepareJsonApiException($e),
            $e instanceof SalesforceException => $e->prepareSalesforceException($e),
            default => parent::prepareException($e)
        };
    }

    private function renderJsonValidationException(ValidationException $exception): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => Arr::first($exception->errors()),
            'fields' => $exception->validator->errors()->keys(),
        ], 400);
    }
}
