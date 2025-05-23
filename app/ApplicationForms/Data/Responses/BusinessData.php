<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Enums\TrustType;
use App\Equifax\Data\ProductData;
use App\Equifax\Enums\Product;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\User;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $entityType,
        public ?TrustType $trustType,
        public ?AnzsicDescription $industry,
        public string $abn,
        public string $acn,
        public string $name,
        public string $legalEntityName,
        public string $businessName,
        public string $website,
        public ?DateTimeImmutable $abnRegistrationDate,
        public ?DateTimeImmutable $gstRegistrationDate,
        public string $businessNotes,
        public ?AddressData $address,
        public string $financialScorecardId,
        /** @var \App\Equifax\Data\ProductData[] $availableReports */
        public array $availableReports = [],
    ) {}

    public static function fromBusiness(Business $business): self
    {
        return new static(
            id: $business->id,
            entityType: KindData::tryFrom($business->kind),
            trustType: $business->trust_type,
            industry: $business->anzsic_code?->toDescription(),
            abn: $business->abn_number ?: '',
            acn: $business->acn_number ?: '',
            name: $business->display_name,
            legalEntityName: $business->business_legal_name ?: '',
            businessName: $business->registered_business_name ?: '',
            website: $business->website ?: '',
            abnRegistrationDate: $business->date_registered_abn,
            gstRegistrationDate: $business->date_registered_gst,
            businessNotes: $business->notes ?: '',
            address: AddressData::tryFrom($business->current_address),
            financialScorecardId: $business->financialScorecard()?->id ?: '',
        );
    }

    public static function fromBusinessApplicationAndUser(Business $business, Application $application, User $user): self
    {
        return static::fromBusiness($business)->withUserContext($application, $user);
    }

    private function withUserContext(Application $application, User $user): self
    {
        return new self(
            id: $this->id,
            entityType: $this->entityType,
            trustType: $this->trustType,
            industry: $this->industry,
            abn: $this->abn,
            acn: $this->acn,
            name: $this->name,
            legalEntityName: $this->legalEntityName,
            businessName: $this->businessName,
            website: $this->website,
            abnRegistrationDate: $this->abnRegistrationDate,
            gstRegistrationDate: $this->gstRegistrationDate,
            businessNotes: $this->businessNotes,
            address: $this->address,
            financialScorecardId: $this->financialScorecardId,
            availableReports: ($user->defaultGroup?->settings?->canUseEquifax ?: false)
                ? collect(Product::availableProductsForApplication($application))
                    ->map(ProductData::fromProduct(...))
                    ->all()
                : [],
        );
    }
}
