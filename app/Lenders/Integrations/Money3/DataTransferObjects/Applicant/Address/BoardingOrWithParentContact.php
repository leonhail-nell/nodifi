<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address;

use App\Lenders\Integrations\Money3\DataTransferObjects\DataTransferObject;
use App\Models\Application\Address as NodifiAddress;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\ResidentialSituation;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

final class BoardingOrWithParentContact extends DataTransferObject
{
    public string $contactName;

    public ?string $fax;

    public Stringable $phone;

    public ?string $title;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'phone' => Str::of($parameters['phone'])->toAustralianPhoneNumber(),
        ]));
    }

    public static function fromModel(NodifiAddress $address): ?self
    {
        if (is_null($reference = $address->reference)) {
            return null;
        }

        return new self([
            'contactName' => $reference->name,
            'phone' => $reference->phone,
        ]);
    }

    public static function fromResidentialSituation(Occupancy $occupancy): ?self
    {
        return in_array(ResidentialSituation::tryFrom($occupancy->residential_situation), [
            ResidentialSituation::boarder(),
            ResidentialSituation::livingWithParents(),
        ]) ? self::fromModel($occupancy->address) : null;
    }
}
