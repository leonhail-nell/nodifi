<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Actions\ApplicationSubmission;

use App\Lenders\Integrations\Money3\Actions\ApplicationSubmission;
use App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException;
use App\Lenders\Integrations\Money3\Requests\SubmitDocumentRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class UploadMultipleDocument extends ApplicationSubmission
{
    /**
     * @throws \App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException
     */
    public function execute(): void
    {
        $this->makeRequest();
    }

    /**
     * @throws \App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException
     */
    public function ensureValidAction(): self
    {
        if (blank($this->traveler->getLoanId())) {
            throw LoanApplicationException::missingLoanId();
        }

        return $this;
    }

    /**
     * @throws \App\Lenders\Integrations\Money3\Exceptions\LoanApplicationException
     */
    private function makeRequest(): void
    {
        $files = $this->collectFiles();

        if (! $files->isNotEmpty()) {
            throw LoanApplicationException::missingFile();
        }

        $this->traveler->setLastFile($files->pop());

        $files->each(fn (string $path) => $this->traveler->sendRequest(
            SubmitDocumentRequest::make(
                $this->traveler->getLenderSubmission(),
                $path,
                $this->traveler->getLoanId()
            )
        ));

        if (($error = $this->traveler->getLastResponse())?->failed()) {
            Log::error('Validation errors encountered when submitting application to Money 3', [
                'reference' => $error->json('traceId'), // Not to be confused with our internal trace ID
                'message' => $error->json('title'),
                'errors' => $error->json('errors'),
            ]);

            throw LoanApplicationException::unableToUploadDocument($error);
        }

    }

    protected function collectFiles(): Collection
    {
        return collect(Storage::allFiles("files/{$this->traveler->getApplication()->guid}"))
            ->filter(fn ($file) => Str::startsWith(basename($file), 'money-3'));
    }
}
