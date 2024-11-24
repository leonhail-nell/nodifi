<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Enums\NotificationType;
use App\Exceptions\MyCRMUserException;
use App\Nodifi\Concerns\Makeable;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class InertiaError implements Responsable
{
    use Makeable;

    private bool $showMyCRMProvisionError;

    public function __construct(
        private Response $response,
        private ?Throwable $exception,
    ) {
        $this->showMyCRMProvisionError = $this->exception instanceof MyCRMUserException;
    }

    public function toResponse($request)
    {
        if ($this->showMyCRMProvisionError || in_array($this->response->getStatusCode(), [500, 503, 401, 404, 403, 419, 429])) {
            return $this->inertiaResponse($request);
        }

        return $this->response;
    }

    private function inertiaResponse(Request $request): Response
    {
        if ($this->isPartialReload($request)) {
            return back()->withNotification(
                NotificationType::Error,
                $this->formatTitle(),
                $this->formatMessage(true)
            );
        }

        return Inertia::render('ErrorPage', [
            'status' => $this->response->getStatusCode(),
            'title' => $this->formatTitle(),
            'message' => $this->formatMessage(),
            'trace' => $this->formatTrace(),
            'showReload' => ! $this->showMyCRMProvisionError,
        ])
            ->toResponse($request)
            ->setStatusCode($this->response->getStatusCode());
    }

    private function formatMessage(bool $withTrace = false): array|string|null
    {
        $message = __(sprintf('errors.message.%s', $this->response->getStatusCode())) ?: __('errors.message.default');

        return match (true) {
            $withTrace => sprintf('%s %s', $message, $this->formatTrace()),
            $this->showMyCRMProvisionError => $this->exception?->getMessage(),
            default => $message,
        };
    }

    private function formatTitle(): string
    {
        return __(sprintf('errors.title.%s', $this->response->getStatusCode())) ?: __('errors.title.default');
    }

    private function formatTrace(): string
    {
        if (! app()->environment('production', 'staging') || ! function_exists('current_context')) {
            return '';
        }

        return sprintf('Trace: %s', Arr::get(current_context(), 'trace_id', 'No trace available.'));
    }

    private function isPartialReload(Request $request): bool
    {
        return $request->hasHeader('X-Inertia-Partial-Component');
    }
}
