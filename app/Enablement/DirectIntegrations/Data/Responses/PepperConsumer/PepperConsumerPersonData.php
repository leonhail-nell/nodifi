<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer;

use App\Data\Data;
use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Lenders\Integrations\Pepper\Support as Pepper;
use App\Models\Application\Person;
use App\Models\Application\Term;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PepperConsumerPersonData extends Data
{
    public string $terms;

    public function __construct(
        public string $personId,
        public string $name,
        public string $email,
        public string $mobileNumber,
        public string $role,
        public bool $displayResidencyStatus,
        public ?ResidencyStatus $residencyStatus,
        /** @var \App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer\PepperConsumerIncomeData[] $incomes */
        public array $incomes,
        public bool $hasAcceptedTerms,
    ) {
        $this->terms = Term::forSlug(TermSlug::PepperPrivacy001)
            ->firstOrFail()
            ->content ?: '';
    }

    public static function fromPerson(Person $person): self
    {
        return new self(
            personId: $person->id,
            name: $person->display_name,
            email: $person->email ?: '',
            mobileNumber: AustralianPhoneNumber::format($person->mobile_phone ?: ''),
            role: $person->parentParts->first()?->kind?->name ?: '',
            displayResidencyStatus: new Pepper\Person($person)->requiresResidencyStatus(),
            residencyStatus: ResidencyStatus::tryFromNull($person->lender_pepper_residency),
            incomes: new Pepper\Person($person)
                ->employments()
                ->map(PepperConsumerIncomeData::fromIncome(...))
                ->values()
                ->all(),
            hasAcceptedTerms: $person
                ->commitments
                ->contains->hasTerm(TermSlug::PepperPrivacy001),
        );
    }
}
