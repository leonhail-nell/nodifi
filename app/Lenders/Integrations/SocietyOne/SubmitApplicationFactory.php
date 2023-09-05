<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\SocietyOne\Requests\SubmitApplicationQuoteRequest;
use App\Lenders\Integrations\SocietyOne\Requests\SubmitApplicationRequest;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Sammyjo20\Saloon\Http\SaloonResponse;

class SubmitApplicationFactory extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', LenderSlug::SocietyOne->value);
    }

    protected function makeRequest(): ?SubmitApplicationRequest
    {
        $applicationQuoteId = $this->applicationQuoteId();
        if (blank($applicationQuoteId)) {
            return null;
        }

        return SubmitApplicationRequest::make(
            $this->application,
            $applicationQuoteId
        );
    }

    protected function responseId(SaloonResponse $response): string
    {
        return $response->json('application.applicationId') ?: '';
    }

    private function applicationQuoteId(): string
    {
        $response = $this->runRequest(
            SubmitApplicationQuoteRequest::make($this->application)
        );

        if (is_null($response)) {
            return '';
        }

        return $response->json('quoteRequest.applicationId') ?: '';
    }
}
