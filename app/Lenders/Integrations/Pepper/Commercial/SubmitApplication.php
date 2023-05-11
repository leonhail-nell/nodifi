<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Commercial;

use App\Lenders\Integrations\Pepper\Requests\Commercial\SubmitApplicationRequest;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Lenders\SubmitsApplications;
use App\Models\Application\Lender;
use Sammyjo20\Saloon\Http\SaloonResponse;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', 'pepper');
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
