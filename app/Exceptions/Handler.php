<?php

namespace App\Exceptions;

use App\Http\Responses\InertiaError;
use App\Nodifi\Salesforce\SalesforceException;
use CloudCreativity\LaravelJsonApi\Exceptions\HandlesErrors;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Neomerx\JsonApi\Exceptions\JsonApiException;
use Throwable;

class Handler extends ExceptionHandler
{
    use HandlesErrors;

    protected $dontReport = [
        JsonApiException::class,
    ];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function render($request, Throwable $exception)
    {
        if ($this->isJsonApi($request, $exception)) {
            Log::info('Rendering JSON-API error.');

            return $this->renderJsonApi($request, $exception);
        }

        if ($this->isInertia($request)) {
            Log::info('Rendering Inertia error.');

            return InertiaError::make(
                parent::render($request, $exception),
                $exception
            )->toResponse($request);
        }

        Log::info('Rendering default error.');

        return parent::render($request, $exception);
    }

    protected function prepareException(Throwable $e): Throwable
    {
        return match (true) {
            $e instanceof SalesforceException => $e->prepareSalesforceException($e),
            default => parent::prepareException($e)
        };
    }

    private function isInertia(Request $request): bool
    {
        return config('app.env') === 'production'
            && tenancy()->initialized
            && ($request->acceptsHtml() || $request->inertia());
    }
}
