<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Data\Data;
use App\Data\KindData;
use App\Enums\Kind;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PartyData extends Data
{
    public function __construct(
        public string $id,
        public KindData $kind,
        public string $name,
    ) {
    }

    public static function fromBusiness(Business $business): static
    {
        return new static(
            id: $business->id,
            kind: new KindData(Kind::Business->value, Kind::Business->name),
            name: $business->display_name,
        );
    }

    public static function fromPerson(Person $person): static
    {
        return new static(
            id: $person->id,
            kind: new KindData(Kind::Person->value, Kind::Person->name),
            name: $person->name ?: 'Person',
        );
    }
}
