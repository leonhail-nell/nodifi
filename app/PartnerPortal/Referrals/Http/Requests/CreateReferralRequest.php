<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Kinds\Purchase;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AustralianPhone;
use App\Rules\MobilePhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            ],
            'securityType' => [
                'nullable',
                Rule::in($this->acceptedSecurityTypes($isForBusiness)),
            ],
            'coPilot' => [
                'boolean',
                Rule::requiredIf(
                    fn () => $isForBusiness
                        && ReferralHub::find($this->input('referralHubId'))?->supports_co_pilot
                ),
            ],
            'isNovatedLease' => [
                'boolean',
                Rule::requiredIf(
                    fn () => $isForBusiness
                        && $this->input('loanType') === Purchase::motorVehicle()->value
                ),
            ],
            'employerName' => [
                'requiredIfAccepted:isNovatedLease',
                'string',
                'max:255',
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
            'otherPhoneNumber' => [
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
            ],
        ];
    }

    private function acceptedSecurityTypes(bool $isForBusiness): array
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
