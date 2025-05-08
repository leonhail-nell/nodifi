<?php

declare(strict_types=1);

namespace App\Leads\Data;

use App\Data\Data;
use App\Enums\RequestHeader;
use App\Enums\YesNo;
use App\Leads\Http\Requests\Api\CreateLeadRequest;
use App\Leads\Http\Requests\Api\Embr\CreateLeadRequest as CreateEmbrLeadRequest;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Money\Money;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LeadData extends Data
{
    public function __construct(
        public PersonData $person,
        public PurchaseData $purchase,
        public AddressData $address,
        public Form $form,
        public int $groupId,
        public ?UtmData $utm = null,
        public ?BusinessData $business = null,
        public ?IntroducerData $introducer = null,
        public bool $forBusinessUse = false,
        public string $notes = '',
        public ?int $ownerId = null,
        public ?string $externalId = null,
    ) {}

    public static function fromCreateLeadRequest(CreateLeadRequest $request): self
    {
        return new self(
            person: new PersonData(
                firstName: $request->input('first_name'),
                lastName: $request->input('last_name'),
                mobile: $request->input('mobile'),
                phone: $request->input('phone'),
                email: $request->input('email'),
            ),
            purchase: new PurchaseData(
                amount: Money::make($request->float('amount')),
                yearOfManufacture: $request->input('purchase.year'),
                make: $request->input('purchase.make'),
                model: $request->input('purchase.model'),
                variant: $request->input('purchase.variant'),
            ),
            address: new AddressData(
                state: $request->input('state'),
                postcode: $request->input('postcode'),
            ),
            form: Form::tryFrom($request->input('form')) ?? Form::lead(),
            groupId: (int) ($request->headers->get(RequestHeader::NodifiGroupId->value) ?: Auth::guard('api')->user()?->default_group_id),
            utm: new UtmData(
                content: $request->input('utm_content'),
                medium: $request->input('utm_medium'),
                source: $request->input('utm_source'),
                campaign: $request->input('utm_campaign'),
                term: $request->input('utm_term'),
            ),
            business: new BusinessData(
                name: $request->input('business_name'),
                abn: $request->input('business_abn'),
            ),
            introducer: new IntroducerData(
                firstName: $request->input('introducer_first_name'),
                lastName: $request->input('introducer_last_name'),
                email: $request->input('introducer_email'),
                phone: $request->input('introducer_phone'),
                businessName: $request->input('introducer_business_name'),
                businessAbn: $request->input('introducer_business_abn'),
            ),
            forBusinessUse: $request->filled('business_name'),
            notes: $request->input('notes', ''),
            ownerId: (int) ($request->headers->get(RequestHeader::NodifiUserId->value) ?: Auth::guard('api')->user()?->id),
            externalId: $request->input('external_id'),
        );
    }

    public static function fromEmbrCreateLeadRequest(CreateEmbrLeadRequest $request): self
    {
        return new self(
            person: new PersonData(
                firstName: $request->input('first_name'),
                lastName: $request->input('last_name'),
                mobile: $request->input('mobile'),
                email: $request->input('email'),
            ),
            purchase: new PurchaseData(
                amount: Money::make($request->float('borrow_amount')),
                make: $request->input('vehicle_make'),
                model: $request->input('vehicle_model'),
                variant: $request->input('vehicle_type'),
            ),
            address: new AddressData(
                suburb: $request->input('city'),
                state: $request->input('state'),
                postcode: $request->input('postcode'),
            ),
            form: Form::embr(),
            groupId: $request->integer('broker_group_id'),
            notes: collect($request->only(
                'credit_rating',
                'over_18_years',
                'australian_resident',
                'employment_status',
                'submission_date',
                'submission_ip',
            ))->map(fn (mixed $value, string $key) => vsprintf('%s: %s', [
                Str::of($key)->title()->replace('_', ' ')->toString(),
                is_bool($value) ? YesNo::fromBooleanValue($value)?->value : $value,
            ]))->implode(PHP_EOL),
            ownerId: $request->integer('broker_id')
        );
    }
}
