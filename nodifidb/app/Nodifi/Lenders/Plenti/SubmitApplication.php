<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Plenti;

use App\Models\Application\Lender;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\Requests\Plenti\SubmitApplicationRequest;
use App\Nodifi\Lenders\SubmitApplication as BaseSubmitApplication;
use Sammyjo20\Saloon\Http\SaloonResponse;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): Lender
    {
        return Lender::firstWhere('slug', 'plenti');
    }

    protected function makeRequest(): ?SubmitApplicationRequest
    {
        return SubmitApplicationRequest::make($this->application);
    }

    protected function responseId(SaloonResponse $response): string
    {
        return $response->json('Id') ?: '';
    }
}
