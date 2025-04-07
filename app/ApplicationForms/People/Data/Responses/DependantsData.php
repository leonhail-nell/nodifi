<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Application\Person;
use Illuminate\Support\Str;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class DependantsData extends Data
{
    public function __construct(
        public ?int $numberOfDependants,
        /** @var string[] $ageOfDependants */
        public array $ageOfDependants,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new static (
            numberOfDependants: $person->number_of_dependants,
            ageOfDependants: Str::of($person->age_of_dependants)
                ->replace(' ', '')
                ->explode(',')
                ->filter(fn ($str) => filled($str))
                ->values()
                ->toArray()
        );
    }
}
