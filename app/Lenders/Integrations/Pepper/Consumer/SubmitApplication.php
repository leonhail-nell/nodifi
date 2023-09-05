<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Consumer;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\Pepper\Requests\Consumer\SubmitApplicationRequest;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Sammyjo20\Saloon\Http\SaloonResponse;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', LenderSlug::Pepper->value);
    }

    protected function makeRequest(): ?SubmitApplicationRequest
    {
        return SubmitApplicationRequest::make(
            $this->application
        );
    }

    protected function responseId(SaloonResponse $response): string
    {
        return $response->json('application.applicationNo') ?: '';
    }
}
