<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3;

use App\Enums\LenderSlug;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Integrations\Money3\Actions\ApplicationSubmission\SubmitLoanApplication;
use App\Lenders\Integrations\Money3\Actions\ApplicationSubmission\UploadMultipleDocument;
use App\Lenders\Integrations\Money3\Requests\SubmitApplicationRequest;
use App\Lenders\Integrations\Money3\Requests\SubmitDocumentRequest;
use App\Lenders\Integrations\Money3\Travelers\SubmissionTraveler;
use App\Lenders\Integrations\Wisr\Exceptions\LoanApplicationException;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Lender;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Saloon\Http\Response;
use Throwable;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    protected function lender(): ?Lender
    {
        return Lender::firstWhere('slug', LenderSlug::Money3->value);
    }

    protected function makeRequest(): ?SubmitDocumentRequest
    {
        $traveler = SubmissionTraveler::make($this->lenderSubmission);

        try {
            /** @var \App\Lenders\Integrations\Money3\Travelers\SubmissionTraveler */
            $traveler = App::make(Pipeline::class)
                ->send($traveler)
                ->through([
                    SubmitLoanApplication::class,
                    UploadMultipleDocument::class,
                ])
                ->thenReturn();

            return SubmitDocumentRequest::make(
                $this->lenderSubmission,
                $traveler->getLastFile(),
                $traveler->getLoanId()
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

            if ($e instanceof LoanApplicationException) {
                $this->failed('Unable to submit Money 3 application', $e->getErrorData());
            } else {
                $this->failed('Unable to submit Money 3 application', [
                    'exception' => $e->getMessage(),
                ]);
            }

            return null;
        }
    }

    protected function responseId(Response $response): string
    {
        return $response->json('loanId') ?: '';
    }

    private function loanId(): string
    {
        $response = $this->runRequest(
            SubmitApplicationRequest::make(
                $this->application
            )
        );

        if (is_null($response)) {
            return '';
        }

        return (string) $response->json('loanId') ?: '';
    }

    private function sendMultipleFileRequest(Collection $files, $loanId): void
    {
        $files->each(fn (string $path) => $this->runRequest(
            SubmitDocumentRequest::make(
                $this->application,
                $path,
                $loanId
            )
        ));
    }

    private function collectFiles(): Collection
    {
        return collect(Storage::allFiles("files/{$this->application->guid}"))
            ->filter(fn ($file) => Str::startsWith(basename($file), 'money-3'));
    }
}
