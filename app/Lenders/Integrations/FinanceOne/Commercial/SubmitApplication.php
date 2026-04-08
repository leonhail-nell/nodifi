<?php

namespace App\Lenders\Integrations\FinanceOne\Commercial;

use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\FinanceOne\Actions\ApplicationSubmission\SubmitDocument;
use App\Lenders\Integrations\FinanceOne\Exceptions\DocumentSubmissionException;
use App\Lenders\Integrations\FinanceOne\Requests\Commercial\SubmitApplicationRequest;
use App\Lenders\Integrations\FinanceOne\Travelers\SubmissionTraveler;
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

            if ($e instanceof DocumentSubmissionException) {
                $this->failed('Unable to submit Finance One application', $e->getErrorData());
            } else {
                $this->failed('Unable to submit Finance One application', [
                    'exception' => $e->getMessage(),
                ]);
            }

            return null;
        }
    }

    protected function responseId(Response $response): string
    {
        return $response->json('application.data.accountId') ?: '';
    }
}
