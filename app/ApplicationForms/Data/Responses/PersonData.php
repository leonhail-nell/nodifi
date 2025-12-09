<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PersonData extends Data
{
    public function __construct(
        public string $id,
        public KindData $kind,
        public string $name,
        public string $phone,
        public string $email,
        public bool $isSoleTrader,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
            kind: KindData::from($person->kind),
            name: $person->display_name,
            phone: $person->mobile_phone ?: $person->other_phone ?: '',
            email: $person->email ?: '',
            isSoleTrader: $person->is_sole_trader,
        );
    }
}
