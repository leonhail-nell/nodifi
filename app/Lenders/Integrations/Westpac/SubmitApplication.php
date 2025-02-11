<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac;

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\Requests\SubmitApplicationRequest;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Saloon\Http\Request;
use Saloon\Http\Response;

class SubmitApplication extends BaseSubmitApplication
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', LenderSlug::Westpac->value);
    }

    protected function makeRequest(): ?Request
    {
        return SubmitApplicationRequest::forSubmission($this->lenderSubmission);
    }

    protected function responseId(Response $response): string
    {
        return $response->json('applicationId');
    }
}
