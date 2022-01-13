<?php

namespace App\Nodifi\SimpleKyc\Resources;

use Spatie\DataTransferObject\DataTransferObject;

class Application extends DataTransferObject
{
    public ?string $id;

    public ?string $abn;

    public ?string $acn;

    public ?string $pcn;

    public ?string $organisationName;

    public ?string $url;

    public ?string $referenceId;

    public static function forId(string $applicationId): self
    {
        return new self([
            'id' => $applicationId,
        ]);
    }

    public static function forBusiness(string $abn): self
    {
        return new self([
            'abn' => $abn,
        ]);
    }

    public static function forCompany(string $acn): self
    {
        return new self([
            'acn' => $acn,
        ]);
    }

    public function __construct(array $parameters = [])
    {
        if (! isset($parameters['referenceId']) || blank($parameters['referenceId'])) {
            $parameters['referenceId'] = $this->referenceId();
        }

        parent::__construct($parameters);
    }

    public function setId(string $applicationId): self
    {
        return new self([
            'id' => $applicationId,
            'abn' => $this->abn,
            'acn' => $this->acn,
            'pcn' => $this->pcn,
            'organisationName' => $this->organisationName,
            'url' => $this->url,
            'referenceId' => $this->referenceId,
        ]);
    }

    public function toArray(): array
    {
        return array_filter([
            'bn' => $this->abn,
            'cn' => $this->acn,
            'pcn' => $this->pcn,
            'organisation_name' => $this->organisationName,
            'url' => $this->url,
            'reference_id' => $this->referenceId,
        ]);
    }

    protected function referenceId(): string
    {
        return 'PositiveLendingSolutions-Nodifi-'.uniqid();
    }

    public function __toString(): string
    {
        return $this->id ?: '';
    }
}
