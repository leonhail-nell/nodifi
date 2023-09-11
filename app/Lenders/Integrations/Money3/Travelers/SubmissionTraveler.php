<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Travelers;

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

    protected ?int $money3LoanId = null;

    protected ?string $lastFile = null;

    public function __construct(
        protected LenderSubmission $submission
    ) {
        $this->application = $submission->application;
    }

    public function getApplication(): Application
    {
        return $this->application;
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

    public function getLoanId(): ?int
    {
        return $this->money3LoanId;
    }

    public function getLastFile(): ?string
    {
        return $this->lastFile;
    }

    public function sendRequest(SaloonRequest $request): ?DataTransferObject
    {
        $this->lastRequest = $request;
        $this->lastResponse = $request->send();

        return $this->lastResponse->dto();
    }

    public function setLoanId(int $id): void
    {
        $this->money3LoanId = $id;
    }

    public function setLastFile(string $path): void
    {
        $this->lastFile = $path;
    }
}
