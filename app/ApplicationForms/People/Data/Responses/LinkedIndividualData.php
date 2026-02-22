<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Individual;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LinkedIndividualData extends Data
{
    public function __construct(
        public string $id,
        public string $displayName,
        public ?CarbonInterface $dateOfBirth,
        public ?string $phone,
        public ?string $email,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            displayName: $individual->display_name,
            dateOfBirth: $individual->date_of_birth,
            phone: $individual->phone?->value(),
            email: $individual->email,
        );
    }

    public static function tryFromIndividual(?Individual $individual): ?self
    {
        if ($individual === null) {
            return null;
        }

        return self::fromIndividual($individual);
    }
}
