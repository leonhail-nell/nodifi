<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\ListViewOption;
use App\Data\Data;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class OrganisationRowData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        /** @var string[] $primaryContacts */
        public array $primaryContacts,
        public string $type,
        public bool $isArchived,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public ?CarbonInterface $createdAt,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: DATE_ATOM)]
        public ?CarbonInterface $updatedAt,
        public string $legalEntityName = '',
        public string $abn = '',
        public string $acn = '',
        public readonly ?IntroducerAgreementType $introducerAgreementType = null,
        public readonly ?string $ownerName = null,
        public readonly ?string $introducerCategory = null,
        public readonly ?bool $hasPortalAccess = null,
        public readonly ?string $state = null,
    ) {}

    public static function fromOrganisation(Organisation $organisation, ?ListViewOption $view = null): self
    {
        return new self(
            id: $organisation->id,
            name: $organisation->display_name,
            primaryContacts: $organisation
                ->primary_contacts
                ->map(fn (Individual $individual) => $individual->display_name)
                ->values()
                ->all(),
            type: $organisation->display_type,
            isArchived: $organisation->isArchived(),
            createdAt: $organisation->created_at,
            updatedAt: $organisation->updated_at,
            legalEntityName: $organisation->legal_name ?: '',
            abn: $organisation->abn ?: '',
            acn: $organisation->acn ?: '',
            introducerAgreementType: $organisation->introducer_agreement_type,
            ownerName: $view?->isAll() || $view?->isAllIntroducers() ? $organisation->owner?->name : null,
            introducerCategory: $view?->isAllIntroducers() ? $organisation->introducer_category?->value : null,
            hasPortalAccess: $view?->isAllIntroducers() && filled($organisation->introducerGroup) ? (bool) $organisation->introducerGroup->active : null,
            state: $view?->isAllIntroducers() ? $organisation->primaryBusinessLocation?->state : null,
        );
    }
}
