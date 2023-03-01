<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\Travelers;

use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Spatie\DataTransferObject\DataTransferObject;

final class SubmissionTraveler
{
    use Makeable;

    protected ?SaloonRequest $lastRequest = null;

    protected ?SaloonResponse $lastResponse = null;

    protected ?string $wisrApplicationId = null;

    protected ?string $wisrOfferId = null;

    public function __construct(
        protected Application $application,
    ) {
        //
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

    public function getWisrApplicationId(): ?string
    {
        return $this->wisrApplicationId;
    }

    public function getWisrOfferId(): ?string
    {
        return $this->wisrOfferId;
    }

    public function sendRequest(SaloonRequest $request): ?DataTransferObject
    {
        $this->lastRequest = $request;
        $this->lastResponse = $request->send();

        return $this->lastResponse->dto();
    }

    public function setWisrApplicationId(string $id): void
    {
        $this->wisrApplicationId = $id;
    }

    public function setWisrOfferId(string $id): void
    {
        $this->wisrOfferId = $id;
    }
}
