<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\Requests\SubmitApplicationRequest;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;

class SubmitApplication extends BaseSubmitApplication
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', LenderSlug::Westpac->value);
    }

    protected function makeRequest(): ?SaloonRequest
    {
        return SubmitApplicationRequest::forSubmission($this->lenderSubmission);
    }

    protected function responseId(SaloonResponse $response): string
    {
        return $response->json('applicationId');
    }
}
