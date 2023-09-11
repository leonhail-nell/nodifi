<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Travelers;

use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Concerns\Makeable;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Spatie\DataTransferObject\DataTransferObject;

final class SubmissionTraveler
{
    use Makeable;

    protected Application $application;

    protected ?SaloonRequest $lastRequest = null;

    protected ?SaloonResponse $lastResponse = null;

    protected ?string $financeOneDocumentId = null;

    public function __construct(
        protected LenderSubmission $submission,
    ) {
        $this->application = $submission->application;
    }

    public function getApplication(): Application
    {
        return $this->application;
    }

    public function getFinanceOneDocumentId(): ?string
    {
        return $this->financeOneDocumentId;
    }

    public function getLastRequest(): ?SaloonRequest
    {
        return $this->lastRequest;
    }

    public function getLastResponse(): ?SaloonResponse
    {
        return $this->lastResponse;
    }

    public function getLenderSubmission(): LenderSubmission
    {
        return $this->submission;
    }

    public function sendRequest(SaloonRequest $request): ?DataTransferObject
    {
        $this->lastRequest = $request;
        $this->lastResponse = $request->send();

        return $this->lastResponse->dto();
    }

    public function setFinanceOneDocumentId(string $id): void
    {
        $this->financeOneDocumentId = $id;
    }
}
