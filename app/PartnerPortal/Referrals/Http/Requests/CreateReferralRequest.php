<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Enums\ReferralType;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Purchase;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AustralianPhone;
use App\Rules\MobilePhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class CreateReferralRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
    {
        $isForBusiness = $this->boolean('isForBusiness');

        return [
            'referralHubId' => [
                'required',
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
                        && ReferralHub::find($this->input('referralHubId'))?->supports_co_pilot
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
                new MobilePhone,
            ],
            'otherContactNumber' => [
                'nullable',
                'string',
                new AustralianPhone,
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
