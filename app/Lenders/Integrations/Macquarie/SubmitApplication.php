<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission\AuthenticateApplication;
use App\Lenders\Integrations\Macquarie\Actions\ApplicationSubmission\SubmitQuote;
use App\Lenders\Integrations\Macquarie\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\Macquarie\Travelers\SubmissionTraveler;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\App;
use Saloon\Http\Response;
use Throwable;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', LenderSlug::Macquarie->value);
    }

    protected function makeRequest(): ?SubmitApplicationRequest
    {
        $traveler = SubmissionTraveler::make($this->lenderSubmission);

        try {
            /** @var \App\Lenders\Integrations\Macquarie\Travelers\SubmissionTraveler */
            $traveler = App::make(Pipeline::class)
                ->send($traveler)
                ->through([
                    AuthenticateApplication::class,
                    SubmitQuote::class,
                ])
                ->thenReturn();

            return SubmitApplicationRequest::make(
                $this->lenderSubmission,
                $traveler->getMacquarieAccessTokenId(),
                $traveler->getMacquarieQuote(),
            );
        } catch (Throwable $e) {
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

            $this->failed('Unable to submit Macquarie application', [
                'exception' => $e->getMessage(),
            ]);

            return null;
        }
    }

    protected function responseId(Response $response): string
    {
        return $response->json('application_id') ?: '';
    }
}
