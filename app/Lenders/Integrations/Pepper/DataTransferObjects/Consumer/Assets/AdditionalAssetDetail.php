<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Lenders\Integrations\Pepper\Enum\AssetClass;
use App\Lenders\Integrations\Pepper\Enum\State;
use App\Lenders\Integrations\Pepper\Enum\SubType;
use App\Models\Application\Purchase;

final class AdditionalAssetDetail extends DataTransferObject
{
    public ?SubType $subType;

    public AssetClass $class;

    public ?string $rbKey;

    public ?string $make;

    public ?string $model;

    public ?int $yearOfManufacture;

    public ?string $vin;

    public ?string $registrationNumber;

    public ?string $engineNumber;

    public ?string $serialNumber;

    public ?State $registrationState;

    public ?string $description;

    public static function fromModel(Purchase $purchase): self
    {
        return new self([
            'subType' => SubType::fromNodifi($purchase->kind_id),
            'class' => AssetClass::fromPurchase($purchase),
            'make' => $purchase->make ?: '',
            'model' => $purchase->model ?: '',
            'yearOfManufacture' => $purchase->year_of_manufacture,
            'vin' => $purchase->vin ?: '',
            'registrationNumber' => $purchase->registration_number ?: '',
            'engineNumber' => $purchase->engine_number ?: '',
            'serialNumber' => $purchase->serial_number ?: '',
            'registrationState' => State::fromNodifi($purchase->registration_state),
            'description' => $purchase->formatted_description,
        ]);
    }

    public function toArray(): array
    {
        return array_of_strings(parent::toArray(), except: [
            'yearOfManufacture',
        ]);
    }
}
