<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\RoleTree\Requests\AddBusinessToRoleTreeRequest;
use App\ApplicationForms\RoleTree\Requests\AddSpvToRoleTreeRequest;
use App\Data\Data;
use App\Enums\CommercialLending\AnzsicCode;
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
        public CarbonImmutable|Optional|null $date_registered_gst,
        public CarbonImmutable|Optional|null $date_registered_abn,
    ) {
    }

    public static function fromAddBusinessToRoleTreeRequest(AddBusinessToRoleTreeRequest|AddSpvToRoleTreeRequest $request): self
    {
        return static::defaultOptional([
            'kind_id' => $request->kindId ?: Kinds\Business::company()->value,
            'business_legal_name' => $request->optional('legalEntityName'),
            'abn_number' => $request->optional('abn'),
            'acn_number' => $request->optional('acn'),
            'registered_business_name' => $request->optional('businessName'),
            'website' => $request->optional('website'),
            'notes' => $request->optional('notes'),
            'anzsic_code' => $request->optional(
                'industry',
                fn ($value) => AnzsicCode::tryFromNull($value)
            ),
            'date_registered_gst' => $request->optional('abnRegistrationDate', fn ($date) => Date::parse($date)),
            'date_registered_abn' => $request->optional('gstRegistrationDate', fn ($date) => Date::parse($date)),
        ]);
    }
}
