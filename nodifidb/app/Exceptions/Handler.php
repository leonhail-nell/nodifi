<?php

namespace App\Exceptions;

use App\Http\Helpers\SalesforceApi\SalesforceException;
use CloudCreativity\LaravelJsonApi\Exceptions\HandlesErrors;
// Json-Api
use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
// Salesforce
use Neomerx\JsonApi\Exceptions\JsonApiException;
use Symfony\Component\HttpKernel\Exception\HttpException;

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
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(Exception $exception)
    {
        parent::report($exception);

        if ($exception instanceof HttpException && ($exception->getStatusCode() === Response::HTTP_UNAUTHORIZED)) {
            Log::error($exception->getMessage());
        }
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Exception $exception)
    {
        if (config('app.env') === 'production') {
            if ($this->isJsonApi($request, $exception)) {
                return $this->renderJsonApi($request, $exception);
            }
        }

        if ($exception instanceof ValidationException && $request->wantsJson()) {
            return $this->renderJsonValidationException($exception);
        }

        return parent::render($request, $exception);
    }

    protected function prepareException(Exception $e)
    {
        if ($e instanceof JsonApiException) {
            return $this->prepareJsonApiException($e);
        } elseif ($e instanceof SalesforceException) {
            return $e->prepareSalesforceException($e);
        }

        return parent::prepareException($e);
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
