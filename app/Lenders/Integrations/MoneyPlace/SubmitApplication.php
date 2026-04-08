<?php

namespace App\Lenders\Integrations\MoneyPlace;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\EstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\SubmitQuoteApplication;
use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission\UpdateEstimateOfferApplication;
use App\Lenders\Integrations\MoneyPlace\Exceptions\MoneyPlaceException;
use App\Lenders\Integrations\MoneyPlace\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\MoneyPlace\Travelers\SubmissionTraveler;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Saloon\Http\Response;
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
                // dispatching any requests, and is handled by the SubmitToLender action.
                throw $e;
            }

            $this->payload = [
                'headers' => $traveler->getLastRequest()?->headers()->all(),
                'query' => $traveler->getLastRequest()?->query()->all(),
                'body' => $traveler->getLastRequest()?->body()->all(),
                'response' => rescue(
                    fn () => $traveler->getLastResponse()?->json(),
                    fn () => $traveler->getLastResponse()?->body(),
                    report: false
                ),
            ];

            if ($e instanceof MoneyPlaceException) {
                $this->failed('Unable to submit Money Place application', $e->getErrorData());
            } else {
                $this->failed('Unable to submit Money Place application', [
                    'exception' => $e->getMessage(),
                ]);
            }

            return null;
        }
    }

    protected function responseId(Response $response): string
    {
        return $response->json('request.id') ?: '';
    }
}
