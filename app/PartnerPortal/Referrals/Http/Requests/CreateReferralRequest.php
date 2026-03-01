<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Rules\MobilePhone;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateReferralRequest extends FormRequest
{
    public function rules()
    {
        $isForBusiness = $this->boolean('isForBusiness');

        $referralHub = match (true) {
            $this->has('referredById') && $this->has('groupId') => $this->authenticatedUser()->defaultGroup?->referralHub,
            default => ReferralHub::firstWhere('id', $this->input('referralHubId')),
        };

        return [
            'referralHubId' => [
                Rule::requiredIf(
                    fn () => is_null($this->authenticatedUser()->introducerGroup?->destinationGroup) && (is_null($this->input('groupId')) || is_null($this->input('referredById')))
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
            'email' => [
                'required',
                'email',
                'max:255',
            ],
            'files' => [
                'nullable',
                'array',
                'max:10',
            ],
            'files.*' => [
                'file',
                'max:20000',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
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

                    // A groupId and referredById will only be supplied when
                    // this request is used by a user of the broker group,
                    // so we can retreve the introducers as such:
                    $isPrivateIntroducer = $this->authenticatedUser()
                        ->defaultGroupOrFail()
                        ->partners
                        ->filter->active
                        ->contains->hasKey($value);

                    if ($isPrivateIntroducer) {
                        return;
                    }

                    if (is_null($group)) {
                        $fail('Invalid group id.');

                        return;
                    }

                    if (is_null($referralHub) || $referralHub::withActiveAgreementForGroup($group)->doesntExist()) {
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

    public function messages(): array
    {
        return [
            'files.*.max' => 'File is larger than 20MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $casted = [];

        foreach (['isForBusiness', 'isNovatedLease', 'hasClientsConsent'] as $field) {
            if ($this->has($field)) {
                $casted[$field] = filter_var($this->input($field), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            }
        }

        $this->merge($casted);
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
