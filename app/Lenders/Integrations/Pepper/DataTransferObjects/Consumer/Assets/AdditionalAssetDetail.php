<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\SubType;

final class AdditionalAssetDetail extends DataTransferObject
{
    public ?SubType $subType;

    public AssetClass $class;

    public ?string $rbKey;

    public ?string $make;

    public ?string $model;

    public int $yearOfManufacture;

    public ?string $vin;

    public ?string $registrationNumber;

    public ?string $engineNumber;

    public ?string $serialNumber;

    public ?State $registrationState;

    public ?string $description;

    public function __construct(array $parameters = [])
    {
        parent::__construct([
            'yearOfManufacture' => $parameters['yearOfManufacture'] ?? 0,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'yearOfManufacture',
        ]);
    }
}
