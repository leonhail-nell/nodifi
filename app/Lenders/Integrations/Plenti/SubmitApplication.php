<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\Plenti\Requests\SubmitApplicationRequest;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Saloon\Contracts\Response;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', LenderSlug::Plenti->value);
    }

    protected function makeRequest(): ?SubmitApplicationRequest
    {
        return SubmitApplicationRequest::make($this->lenderSubmission);
    }

    protected function responseId(Response $response): string
    {
        return $response->json('Id') ?: '';
    }
}
