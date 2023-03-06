<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities;

use App\Models\Application\Person;
use App\Nodifi\Enum\Values\MedicareColourOfCard;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObject;

final class Medicare extends DataTransferObject
{
    public MedicareColourOfCard $cardColour;

    public CarbonInterface $expiryDate;

    public ?string $middleNameInitial;

    public string $number;

    public int $referenceNumber;

    public static function fromModel(Person $person): ?self
    {
        if (! $person->hasMedicare()) {
            return null;
        }

        return new static([
            'cardColour' => $person->medicare_colour_of_card,
            'expiryDate' => $person->medicare_expiry,
            'middleNameInitial' => Str::of($person->middle_name)->substr(0, 1)->upper()->__toString(),
            'number' => $person->medicare_number,
            'referenceNumber' => (int) $person->medicare_position_on_card,
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'cardColour' => (string) $this->cardColour,
            'expiryDate' => $this->expiryDate->format('m/Y'),
            'middleNameInitial' => (string) $this->middleNameInitial,
        ]);
    }
}
