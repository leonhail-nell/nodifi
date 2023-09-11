<?php

namespace App\Lenders\Integrations\Wisr;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\CheckLoanApplicationStatus;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\CheckRateEstimateStatus;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\DraftLoanApplication;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\RequestRateEstimate;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\SubmitLoanApplication;
use App\Lenders\Integrations\Wisr\Requests\CheckLoanApplicationStatusRequest;
use App\Lenders\Integrations\Wisr\Travelers\SubmissionTraveler;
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
        return Lender::firstWhere('slug', LenderSlug::Wisr->value);
    }

    protected function makeRequest(): ?CheckLoanApplicationStatusRequest
    {
        $traveler = SubmissionTraveler::make($this->lenderSubmission);

        try {
            /** @var \App\Lenders\Integrations\Wisr\Travelers\SubmissionTraveler */
            $traveler = App::make(Pipeline::class)
                ->send($traveler)
                ->through([
                    RequestRateEstimate::class,
                    CheckRateEstimateStatus::class,
                    DraftLoanApplication::class,
                    CheckLoanApplicationStatus::class,
                    SubmitLoanApplication::class,
                ])
                ->thenReturn();

            return CheckLoanApplicationStatusRequest::make(
                $this->lenderSubmission,
                $traveler->getWisrApplicationId()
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

            $this->failed("Unable to submit Wisr application: {$e->getMessage()}");

            return null;
        }
    }

    protected function responseId(SaloonResponse $response): string
    {
        return $response->json('getWisrApplicationId') ?: '';
    }
}
