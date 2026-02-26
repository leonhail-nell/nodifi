<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class IndexData extends Data
{
    public function __construct(
        public IndexApplicantData $primary,
        public ?IndexApplicantData $secondary,
        public ?IndexApplicantData $household,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $primary = $application->primaryApplicant();
        $secondary = $application->secondaryPerson();

        $primary?->loadMissing([
            'assets.liabilities.expenses',
            'assets.expenses.liabilities',
            'assets.incomes',
            'liabilities.assets',
        ]);

        $secondary?->loadMissing([
            'assets.liabilities.expenses',
            'assets.expenses.liabilities',
            'assets.incomes',
            'liabilities.assets',
        ]);

        return new self(
            primary: IndexApplicantData::fromPerson($primary),
            secondary: IndexApplicantData::fromPerson($secondary),
            household: IndexApplicantData::fromHousehold($primary, $secondary),
        );
    }
}
