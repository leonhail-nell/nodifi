<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\Businesses\Requests\UpdateBusinessRequest;
use App\ApplicationForms\Enquiry\Requests\CreatePrimaryEntityRequest;
use App\ApplicationForms\Enquiry\Requests\UpdatePrimaryEntityRequest;
use App\ApplicationForms\RoleTree\Requests\AddBusinessToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddSpvToRoleTreeRequest;
use App\Data\Data;
use App\Enums\CommercialLending\AnzsicCode;
use App\Enums\CommercialLending\AnzsicDescription;
use App\Enums\TrustType;
use App\Nodifi\Enum\Kinds;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Optional;

class UpdateBusinessData extends Data
{
    public function __construct(
        public Optional|string|null $kind_id,
        public Optional|string|null $business_legal_name,
        public Optional|string|null $abn_number,
        public Optional|string|null $acn_number,
        public Optional|string|null $registered_business_name,
        public Optional|string|null $website,
        public Optional|string|null $notes,
        public AnzsicCode|Optional|null $anzsic_code,
        public TrustType|Optional|null $trust_type,
        public CarbonImmutable|Optional|null $date_registered_abn,
        public CarbonImmutable|Optional|null $date_registered_gst,
        public Optional|string|null $organisation_id,
    ) {}

    public static function fromUpdateBusinessRequest(
        UpdateBusinessRequest
        |UpdatePrimaryEntityRequest $request,
    ): self {
        return static::defaultOptional([
            'business_legal_name' => $request->optional('legalEntityName'),
            'abn_number' => $request->optional('abn'),
            'acn_number' => $request->optional('acn'),
            'registered_business_name' => $request->optional('businessName'),
            'date_registered_abn' => $request->optional(
                'abnRegistrationDate',
                fn ($date) => Date::parse($date)
            ),
            'date_registered_gst' => $request->optional(
                'gstRegistrationDate',
                fn ($date) => Date::parse($date)
            ),
            'anzsic_code' => $request->optional(
                'industry',
                fn ($value) => AnzsicDescription::tryFromNull($value)?->toCode()
            ),
            'trust_type' => $request->optional(
                'trustType',
                fn ($value) => TrustType::tryFromNull($value)
            ),
            'website' => $request->optional('website'),
            'notes' => $request->optional('businessNotes'),
            'kind_id' => $request instanceof UpdateBusinessRequest
                ? $request->optional('entityType')
                : Optional::create(),
            'organisation_id' => $request->optional('organisationId'),
        ]);
    }

    public static function fromCreateBusinessRequest(
        CreatePrimaryEntityRequest $request,
    ): self {
        return static::defaultOptional([
            'kind_id' => $request->optional('entityType'),
            'business_legal_name' => $request->optional('legalEntityName'),
            'abn_number' => $request->optional('abn'),
            'acn_number' => $request->optional('acn'),
            'registered_business_name' => $request->optional('businessName'),
            'date_registered_abn' => $request->optional(
                'abnRegistrationDate',
                fn ($date) => Date::parse($date)
            ),
            'date_registered_gst' => $request->optional(
                'gstRegistrationDate',
                fn ($date) => Date::parse($date)
            ),
            'anzsic_code' => $request->optional(
                'industry',
                fn ($value) => AnzsicDescription::tryFromNull($value)?->toCode()
            ),
            'trust_type' => $request->optional(
                'trustType',
                fn ($value) => TrustType::tryFromNull($value)
            ),
            'website' => $request->optional('website'),
            'notes' => $request->optional('businessNotes'),
        ]);
    }

    public static function fromAddBusinessToRoleTreeRequest(
        AddBusinessToRoleTreeRequest
        |AddSpvToRoleTreeRequest $request,
    ): self {
        return static::defaultOptional([
            'kind_id' => $request->kindId ?: Kinds\Business::company()->value,
            'business_legal_name' => $request->optional('legalEntityName'),
            'abn_number' => $request->optional('abn'),
            'acn_number' => $request->optional('acn'),
            'registered_business_name' => $request->optional('businessName'),
            'website' => $request->optional('website'),
            'notes' => $request->optional('businessNotes'),
            'anzsic_code' => $request->optional(
                'industry',
                fn ($value) => AnzsicDescription::tryFromNull($value)?->toCode()
            ),
            'trust_type' => $request->optional(
                'trustType',
                fn ($value) => TrustType::tryFromNull($value)
            ),
            'date_registered_abn' => $request->optional(
                'abnRegistrationDate',
                fn () => $request->localDate('abnRegistrationDate'),
            ),
            'date_registered_gst' => $request->optional(
                'gstRegistrationDate',
                fn () => $request->localDate('gstRegistrationDate'),
            ),
        ]);
    }
}
