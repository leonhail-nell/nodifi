<?php

declare(strict_types=1);

namespace App\Embr\Data;

use App\Data\Data;
use App\Embr\Http\Requests\Api\CreateLeadRequest;
use App\Enums\YesNo;
use App\Models\Application\Group;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use App\User;
use Brick\PhoneNumber\PhoneNumber;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

class LeadData extends Data
{
    public LoanType $type;

    public function __construct(
        public User $owner,
        public Group $group,
        public string $firstName,
        public string $lastName,
        public string $email,
        public PhoneNumber $mobile,
        public string $suburb,
        public string $state,
        public string $postcode,
        public PurchaseData $purchase,
        public Money $amount,
        public Form $form,
        public CarbonInterface $submissionDate,
        public ?string $notes = null,
        ?LoanType $type = null,
    ) {
        $this->type = $type ?: LoanType::assetFinance();
    }

    public static function fromCreateLeadRequest(CreateLeadRequest $request): static
    {
        return new static(
            owner: User::find($request->integer('broker_id')),
            group: Group::find($request->integer('broker_group_id')),
            firstName: $request->input('first_name'),
            lastName: $request->input('last_name'),
            email: $request->input('email'),
            mobile: PhoneNumber::parse($request->input('mobile'), 'AU'),
            suburb: $request->input('city'),
            state: $request->input('state'),
            postcode: $request->input('postcode'),
            amount: Money::make($request->float('borrow_amount')),
            purchase: new PurchaseData(
                make: $request->input('vehicle_make'),
                model: $request->input('vehicle_model'),
                variant: $request->input('vehicle_type'),
            ),
            form: Form::embr(),
            submissionDate: $request->date('submission_date'),
            notes: collect($request->only(
                'credit_rating',
                'over_18_years',
                'australian_resident',
                'employment_status',
                'submission_date',
                'submission_ip',
            ))->map(fn (mixed $value, string $key) => vsprintf('%s: %s', [
                Str::of($key)->title()->replace('_', ' ')->toString(),
                is_bool($value) ? YesNo::fromBooleanValue($value)->value : $value,
            ]))->implode(PHP_EOL)
        );
    }
}
