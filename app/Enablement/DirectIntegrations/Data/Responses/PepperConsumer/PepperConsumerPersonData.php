<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer;

use App\Data\Data;
use App\Enums\TermSlug;
use App\Lenders\Integrations\Pepper\Enum\ResidencyStatus;
use App\Models\Application\Person;
use App\Models\Application\Term;
use App\Nodifi\Enum\Kinds;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PepperConsumerPersonData extends Data
{
    public string $terms;

    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $mobileNumber,
        public string $role,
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
            id: $person->id,
            name: $person->display_name,
            email: $person->email ?: '',
            mobileNumber: AustralianPhoneNumber::format($person->mobile_phone ?: ''),
            role: $person->parentParts->first()?->kind?->name ?: '',
            residencyStatus: ResidencyStatus::tryFromNull($person->lender_pepper_residency),
            incomes: $person
                ->incomes
                ->reject->isPrevious()
                ->filter->hasKind(
                    Kinds\Income::PAYGEmployment(),
                    Kinds\Income::selfEmployed(),
                    Kinds\Income::noIncome(),
                    Kinds\Income::agePension(),
                    Kinds\Income::privatePension(),
                )
                ->map(PepperConsumerIncomeData::fromIncome(...))
                ->values()
                ->all(),
            hasAcceptedTerms: $person
                ->commitments
                ->contains->hasTerm(TermSlug::PepperPrivacy001),
        );
    }
}
