<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects;

use App\Models\Application\Application;

final class Broker extends DataTransferObject
{
    /**
     * Company may be instantiated as `null` and set later using `withCompanyName`
     */
    public ?string $company;

    /**
     * Company Id may be instantiated as `null` and set later using `withCompanyId`
     */
    public ?int $companyId;

    /**
     * Firstname can be overwrite using `withBrokerName`
     */
    public string $firstName;

    /**
     * Id may be instantiated as `null` and set later using `withBrokerId`
     */
    public ?int $id;

    /**
     * Lastname can be overwrite using `withBrokerName`
     */
    public string $lastName;

    public static function fromModel(Application $application): self
    {
        $user = $application->userConnector()->first();

        return new self([
            'firstName' => $user->first_name,
            'lastName' => $user->last_name,
        ]);
    }

    public function withBrokerId(int $brokerId): static
    {
        $this->id = $brokerId;

        return $this;
    }

    public function withCompanyId(int $companyId): static
    {
        $this->companyId = $companyId;

        return $this;
    }

    public function withCompanyName(string $companyName): static
    {
        $this->company = $companyName;

        return $this;
    }

    public function withBrokerName(?string $firstName, ?string $lastName): static
    {
        if (is_null($firstName) || is_null($lastName)) {
            return $this;
        }

        $this->firstName = $firstName;
        $this->lastName = $lastName;

        return $this;
    }
}
