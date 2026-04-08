<?php

namespace App\Lenders\Integrations\Wisr;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\CheckLoanApplicationStatus;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\CheckRateEstimateStatus;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\DraftLoanApplication;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\RequestRateEstimate;
use App\Lenders\Integrations\Wisr\Actions\ApplicationSubmission\SubmitLoanApplication;
use App\Lenders\Integrations\Wisr\Exceptions\WisrSubmissionException;
use App\Lenders\Integrations\Wisr\Requests\CheckLoanApplicationStatusRequest;
use App\Lenders\Integrations\Wisr\Travelers\SubmissionTraveler;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\ValidationException;
use Saloon\Contracts\Body\HasBody;
use Saloon\Http\Response;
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
                // dispatching any requests, and is handled by the SubmitToLender action.
                throw $e;
            }

            $this->payload = [
                'headers' => $traveler->getLastRequest()?->headers()->all(),
                'query' => $traveler->getLastRequest()?->query()->all(),
                'body' => $traveler->getLastRequest() instanceof HasBody ? $traveler->getLastRequest()->body() : null,
                'response' => rescue(
                    fn () => $traveler->getLastResponse()?->json(),
                    fn () => $traveler->getLastResponse()?->body(),
                    report: false
                ),
            ];

            if ($e instanceof WisrSubmissionException) {
                $this->failed('Unable to submit Wisr application', $e->getErrorData());
            } else {
                $this->failed('Unable to submit Wisr application', [
                    'exception' => $e->getMessage(),
                ]);
            }

            return null;
        }
    }

    protected function responseId(Response $response): string
    {
        return $response->json('getWisrApplicationId') ?: '';
    }
}
