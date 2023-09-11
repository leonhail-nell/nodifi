<?php

namespace App\Lenders\Integrations\FinanceOne\Commercial;

use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\FinanceOne\Actions\ApplicationSubmission\SubmitDocument;
use App\Lenders\Integrations\FinanceOne\Requests\Commercial\SubmitApplicationRequest;
use App\Lenders\Integrations\FinanceOne\Travelers\SubmissionTraveler;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Throwable;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', 'finance-one');
    }

    protected function makeRequest(): ?SubmitApplicationRequest
    {
        $traveler = SubmissionTraveler::make($this->lenderSubmission);

        try {
            /** @var \App\Lenders\Integrations\FinanceOne\Travelers\SubmissionTraveler */
            $traveler = App::make(Pipeline::class)
                ->send($traveler)
                ->through([
                    SubmitDocument::class,
                ])
                ->thenReturn();

            return SubmitApplicationRequest::make(
                $this->lenderSubmission,
                $traveler->getFinanceOneDocumentId(),
            );
        } catch (Throwable $e) {
            if ($e instanceof ValidationException) {
                // A ValidationException here means that we failed to create a DTO before
                // dispatching any requests, and is handled by the LenderSubmitService.
                throw $e;
            }

            $this->payload = [
                'headers' => $traveler->getLastRequest()?->getHeaders(),
                'query' => $traveler->getLastRequest()?->getQuery(),
                'body' => $traveler->getLastRequest()?->defaultData(),
                'response' => $traveler->getLastResponse()?->json() ?: $traveler->getLastResponse()?->body(),
            ];

            $this->failed("Unable to submit Finance One application: {$e->getMessage()}");

            return null;
        }
    }

    protected function responseId(SaloonResponse $response): string
    {
        return $response->json('application.data.accountId') ?: '';
    }
}
