<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Data\Responses;

use App\Crm\Enums\IntroducerAgreementType;
use App\Data\Data;
use App\Models\Crm\Individual;
use App\User;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class IndividualRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly ?string $phone,
        public readonly ?string $email,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public readonly ?CarbonInterface $createdAt,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public readonly ?CarbonInterface $updatedAt,
        public readonly int $totalApplications,
        public readonly int $applicationsWon,
        public readonly bool $isArchived,
        public readonly bool $isSoleTrader,
        public readonly bool $isIntroducer,
        public readonly bool $isAfxIntroducer,
        public readonly ?string $introducerPhone = null,
        public readonly ?string $introducerEmail = null,
        public readonly ?string $introducerOrganisationName = null,
        public readonly ?bool $hasPortalAccess = null,
        public readonly ?string $ownerName = null,
        public readonly ?string $introducerUserId = null,
    ) {}

    public static function fromIndividual(
        Individual $individual,
        ?User $introducerUser = null,
    ): self {
        return new self(
            id: $individual->id,
            name: $individual->display_name,
            phone: $individual->phone?->formatted(),
            email: $individual->email,
            createdAt: $individual->created_at,
            updatedAt: $individual->updated_at,
            totalApplications: $individual->applicationsAsApplicant()->count(),
            applicationsWon: $individual->wonApplicationsAsApplicant()->count(),
            isArchived: $individual->is_archived,
            isSoleTrader: $individual->is_sole_trader,
            isIntroducer: $individual->isIntroducer(),
            isAfxIntroducer: $introducerUser?->defaultGroup?->introducerOrganisationForBrokerGroup($individual->owningBrokerGroup)?->introducer_agreement_type === IntroducerAgreementType::AFX,
            introducerPhone: $introducerUser?->userSetting?->introducer_phone?->formatted(),
            introducerEmail: $introducerUser?->userSetting?->introducer_email,
            introducerOrganisationName: $introducerUser?->defaultGroup?->introducerOrganisations?->first()?->display_name,
            hasPortalAccess: filled($introducerUser) ? $introducerUser->active && filled($introducerUser->password) : null,
            ownerName: $individual->owner?->name,
            introducerUserId: $introducerUser?->id,
        );
    }
}
