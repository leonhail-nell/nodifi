<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Enums\ReferralType;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Purchase;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AustralianPhone;
use App\Rules\MobilePhone;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CreateReferralRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        $isForBusiness = $this->boolean('isForBusiness');
        $referralHub = match (true) {
            $this->has('referredById') && $this->has('groupId') => $this->user()->defaultGroup?->referralHub,
            default => ReferralHub::find($this->input('referralHubId')),
        };

        return [
            'referralHubId' => [
                Rule::requiredIf(
                    fn () => is_null($this->input('groupId')) || is_null($this->input('referredById'))
                ),
                'exists:referral_hubs,id',
            ],
            'isForBusiness' => [
                'required',
                'boolean',
            ],
            'loanAmount' => [
                'required',
                'numeric',
                'max:99999999',
            ],
            'loanPurpose' => [
                'nullable',
                Rule::in($this->acceptedLoanPurpose($isForBusiness)),
            ],
            'referralType' => [
                'nullable',
                new Enum(ReferralType::class),
                Rule::requiredIf(
                    fn () => $isForBusiness
                        && $referralHub?->supports_co_pilot
                ),
            ],
            'isNovatedLease' => [
                'boolean',
                function ($attribute, bool $value, $fail) use ($isForBusiness) {
                    if ($value && $this->input('loanPurpose') !== Purchase::motorVehicle()->value) {
                        $fail('Novated lease is only available for motor vehicle loans.');
                    }

                    if ($value && $isForBusiness) {
                        $fail('Novated lease is not available for business loans.');
                    }
                },
            ],
            'employerName' => [
                'string',
                'nullable',
                'max:255',
                'requiredIfAccepted:isNovatedLease',
            ],
            'submissionNotes' => [
                'nullable',
                'string',
                'max:500',
            ],
            'firstName' => [
                'required',
                'string',
                'max:255',
            ],
            'lastName' => [
                'required',
                'string',
                'max:255',
            ],
            'mobileNumber' => [
                'required',
                'string',
                new MobilePhone(),
            ],
            'otherContactNumber' => [
                'nullable',
                'string',
                new AustralianPhone(),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
            ],
            'hasClientsConsent' => [
                'required',
                'boolean',
                'accepted',
            ],
            'groupId' => [
                'sometimes',
                function ($attribute, string $value, $fail) use ($referralHub) {
                    $group = Group::find($value);

                    if (is_null($group)) {
                        $fail('Invalid group id.');

                        return;
                    }

                    if ($referralHub::withActiveAgreementForGroup($group)->doesntExist()) {
                        $fail('Referring partner has no agreement with the selected referral hub.');
                    }
                },
            ],
            'referredById' => [
                'sometimes',
                function ($attribute, string $value, $fail) {
                    $user = User::find($value);

                    if (is_null($user)) {
                        $fail('Invalid user id.');

                        return;
                    }

                    if ($user->groups()->where('id', $this->input('groupId'))->doesntExist()) {
                        $fail('Referring person does not belongs to the selected referring partner.');
                    }
                },
            ],
        ];
    }

    private function acceptedLoanPurpose(bool $isForBusiness): array
    {
        if ($isForBusiness) {
            return collect(Purchase::toArray())
                ->keys()
                ->except([
                    Purchase::realEstateEstablished()->value,
                    Purchase::townhouse()->value,
                    Purchase::vacantLand()->value,
                    Purchase::servicedApartment()->value,
                    Purchase::semiDetachedHouse()->value,
                    Purchase::kitHome()->value,
                    Purchase::hobbyFarm()->value,
                    Purchase::duplex()->value,
                    Purchase::apartmentUnitFlat()->value,
                    Purchase::realEstateConstruction()->value,
                ])
                ->values()
                ->toArray();
        }

        return [
            Purchase::purchase()->value,
            Purchase::motorVehicle()->value,
            Purchase::leisureGoods()->value,
            Purchase::boatMoared()->value,
            Purchase::boatTrailered()->value,
            Purchase::camperTrailer()->value,
            Purchase::caravan()->value,
            Purchase::horseFloat()->value,
            Purchase::jetski()->value,
            Purchase::lightTrailer()->value,
            Purchase::marineEngine()->value,
            Purchase::motorbikeRoadRegistered()->value,
            Purchase::motorhome()->value,
            Purchase::trailBikeUnregistered()->value,
            Purchase::otherNotListed()->value,
        ];
    }
}
