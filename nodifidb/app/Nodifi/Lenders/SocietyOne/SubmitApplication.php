<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\SocietyOne;

use App\Models\Application\Lender;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\Requests\SocietyOne\SubmitApplicationQuoteRequest;
use App\Nodifi\Lenders\Requests\SocietyOne\SubmitApplicationRequest;
use App\Nodifi\Lenders\SubmitApplication as BaseSubmitApplication;
use Sammyjo20\Saloon\Http\SaloonResponse;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): Lender
    {
        return Lender::firstWhere('slug', 'society-one');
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
