<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Travelers;

use App\Lenders\Integrations\Macquarie\DataTransferObjects\Response\Quote;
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

    protected ?string $macquarieApplicationId = null;

    protected ?string $macquarieAccessTokenId = null;

    protected ?Quote $macquarieQuote = null;

    public function __construct(
        protected LenderSubmission $submission,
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

    public function getMacquarieApplicationId(): ?string
    {
        return $this->macquarieApplicationId;
    }

    public function getMacquarieAccessTokenId(): ?string
    {
        return $this->macquarieAccessTokenId;
    }

    public function getMacquarieQuote(): ?Quote
    {
        return $this->macquarieQuote;
    }

    public function sendRequest(SaloonRequest $request): ?DataTransferObject
    {
        $this->lastRequest = $request;
        $this->lastResponse = $request->send();

        return $this->lastResponse->dto();
    }

    public function setMacquarieApplicationId(string $id): void
    {
        $this->macquarieApplicationId = $id;
    }

    public function setMacquarieAccessTokenId(string $id): void
    {
        $this->macquarieAccessTokenId = $id;
    }

    public function setMacquarieQuote(Quote $quote): void
    {
        $this->macquarieQuote = $quote;
    }
}
