<?php

namespace App\Lenders\Wisr;

use App\Lenders\Wisr\Actions\ApplicationSubmission\CheckLoanApplicationStatus;
use App\Lenders\Wisr\Actions\ApplicationSubmission\CheckRateEstimateStatus;
use App\Lenders\Wisr\Actions\ApplicationSubmission\DraftLoanApplication;
use App\Lenders\Wisr\Actions\ApplicationSubmission\RequestRateEstimate;
use App\Lenders\Wisr\Actions\ApplicationSubmission\SubmitLoanApplication;
use App\Lenders\Wisr\Requests\CheckLoanApplicationStatusRequest;
use App\Lenders\Wisr\Travelers\SubmissionTraveler;
use App\Models\Application\Lender;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\SubmitApplication as BaseSubmitApplication;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Throwable;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): Lender
    {
        return Lender::firstWhere('slug', 'wisr');
    }

    protected function makeRequest(): ?CheckLoanApplicationStatusRequest
    {
        $traveler = SubmissionTraveler::make($this->application);

        try {
            /** @var \App\Lenders\Wisr\Travelers\SubmissionTraveler */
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
                $this->application,
                $traveler->getWisrApplicationId(),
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
