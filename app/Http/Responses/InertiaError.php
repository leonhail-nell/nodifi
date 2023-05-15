<?php

declare(strict_types=1);

namespace App\Http\Responses;

use App\Enums\NotificationType;
use App\Nodifi\Concerns\Makeable;
use Illuminate\Contracts\Support\Responsable;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class InertiaError implements Responsable
{
    use Makeable;

    public function __construct(
        private Response $response
    ) {
    }

    public function toResponse($request)
    {
        if (in_array($this->response->getStatusCode(), [500, 503, 401, 404, 403, 419])) {
            return $this->inertiaResponse($request);
        }

        return $this->response;
    }

    private function inertiaResponse($request)
    {
        if ($request->header('X-Inertia')) {
            return back()->notify(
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
        ])
            ->toResponse($request)
            ->setStatusCode($this->response->getStatusCode());
    }

    private function formatMessage(bool $withTrace = false): string
    {
        $message = __(sprintf('errors.message.%s', $this->response->getStatusCode())) ?: __('errors.message.default');

        if ($withTrace) {
            return sprintf('%s %s', $message, $this->formatTrace());
        }

        return $message;
    }

    private function formatTitle(): string
    {
        return __(sprintf('errors.title.%s', $this->response->getStatusCode())) ?: __('errors.title.default');
    }

    private function formatTrace(): string
    {
        return '';
    }
}
