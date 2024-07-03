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
        public IndexApplicantData $household,
        public IndexApplicantData $primary,
        public ?IndexApplicantData $secondary,
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        $primary = $application->primaryApplicant();
        $secondary = $application->secondaryPerson();

        return new self(
            primary: IndexApplicantData::fromPerson($primary),
            secondary: IndexApplicantData::fromPerson($secondary),
            household: IndexApplicantData::fromHousehold($primary, $secondary),
        );
    }
}
