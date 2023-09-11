<?php

namespace App\Lenders\Integrations\MoneyPlace;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\EstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\SubmitQuoteApplication;
use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\UpdateEstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\MoneyPlace\Travelers\SubmissionTraveler;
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
        return Lender::firstWhere('slug', LenderSlug::MoneyPlace->value);
    }

    protected function makeRequest(): ?SubmitApplicationRequest
    {
        $traveler = SubmissionTraveler::make($this->lenderSubmission);

        try {
            /** @var \App\Lenders\Integrations\MoneyPlace\Travelers\SubmissionTraveler */
            $traveler = App::make(Pipeline::class)
                ->send($traveler)
                ->through([
                    SubmitQuoteApplication::class,
                    EstimateOfferApplication::class,
                    UpdateEstimateOfferApplication::class,
                ])
                ->thenReturn();

            return SubmitApplicationRequest::make(
                $this->lenderSubmission,
                $traveler->getMoneyPlaceApplicationId()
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

            $this->failed("Unable to submit Money Place application: {$e->getMessage()}");

            return null;
        }
    }

    protected function responseId(SaloonResponse $response): string
    {
        return $response->json('request.id') ?: '';
    }
}
