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
        if (in_array($this->response->getStatusCode(), [500, 503, 404, 403])) {
            return $this->inertiaResponse($request);
        }

        if ($this->response->getStatusCode() === 419) {
            return back()->notify(
                NotificationType::Error,
                'The page has expired.',
                'Please refresh the page and try again.'
            );
        }

        return $this->response;
    }

    private function inertiaResponse($request)
    {
        if ($request->inertia()) {
            return back()->notify(
                NotificationType::Error,
                $this->formatTitle(),
                sprintf('%s%s', $this->formatMessage(), $this->formatTrace())
            );
        }

        if (! $request->routeIs('inertia.home')) {
            return redirect(route('inertia.home'))->notify(
                NotificationType::Error,
                $this->formatTitle(),
                sprintf('%s%s', $this->formatMessage(), $this->formatTrace())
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

    private function formatMessage(): string
    {
        return 'Please refresh the page and try again.';
    }

    private function formatTitle(): string
    {
        return '😭 Sorry, an error ocurred.';
    }

    private function formatTrace(): string
    {
        return '';
    }
}
