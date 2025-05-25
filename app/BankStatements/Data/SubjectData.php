<?php

declare(strict_types=1);

namespace App\BankStatements\Data;

use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SubjectData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            $person->id,
            $person->display_name,
        );
    }

    public static function fromBusiness(Business $business): self
    {
        return new self(
            $business->id,
            $business->display_name,
        );
    }
}
