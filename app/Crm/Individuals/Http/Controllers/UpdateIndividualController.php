<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Enum\IntroducerAgreementType;
use App\Crm\Enum\IntroducerCategory;
use App\Crm\Individuals\Data\Responses\IndividualData;
use App\Crm\Individuals\Http\Requests\UpdateIndividualRequest;
use App\Models\Application\Address;
use App\Models\Crm\Individual;
use App\Nodifi\Enum\Values\State;
use App\Values\AustralianPhoneNumber;
use RuntimeException;

final readonly class UpdateIndividualController
{
    public function __invoke(
        UpdateIndividualRequest $request,
        Individual $individual,
    ) {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            new RuntimeException()
        );

        $individual->update([
            'first_name' => $request->input('firstName'),
            'middle_name' => $request->input('middleName'),
            'last_name' => $request->input('lastName'),
            'preferred_name' => $request->input('preferredName'),
            'phone' => $request->has('phone')
                ? AustralianPhoneNumber::make($request->input('phone'))
                : null,
            'email' => $request->input('email'),
            'date_of_birth' => $request->date('dateOfBirth'),
            'is_sole_trader' => $request->boolean('isSoleTrader'),
            'abn' => $request->input('abn'),
            'legal_entity_name' => $request->input('legalEntityName'),
            'business_name' => $request->input('businessName'),
            'website' => $request->input('website'),
            'abn_registration_date' => $request->date('abnRegistrationDate'),
            'gst_registration_date' => $request->date('gstRegistrationDate'),
            'business_background' => $request->input('businessBackground'),
            'introducer_agreement_type' => $request->enum('introducerAgreementType', IntroducerAgreementType::class),
            'introducer_category' => $request->enum('introducerCategory', IntroducerCategory::class),
            'introducer_other_category' => $request->input('introducerOtherCategory'),
            'introducer_primary_email' => $request->input('introducerPrimaryEmail'),
            'introducer_secondary_email' => $request->input('introducerSecondaryEmail'),
            'introducer_bank_account_name' => $request->input('introducerBankAccountName'),
            'introducer_bank_account_bsb' => $request->input('introducerBankAccountBsb'),
            'introducer_bank_account_number' => $request->input('introducerBankAccountNumber'),
        ]);

        if (! empty($request->array('residentialAddress'))) {
            $residentialAddress = Address::updateOrCreate(
                ['id' => $individual->residential_address_id],
                $this->addressAttributesFromRequest($request->array('residentialAddress'))
            );

            $individual->residential_address_id = $residentialAddress->id;
        }

        if (! empty($request->array('postalAddress'))) {
            $postalAddress = Address::updateOrCreate(
                ['id' => $individual->postal_address_id],
                $this->addressAttributesFromRequest($request->array('postalAddress'))
            );

            $individual->postal_address_id = $postalAddress->id;
        }

        if (! empty($request->array('primaryBusinessLocation'))) {
            $primaryBusinessLocation = Address::updateOrCreate(
                ['id' => $individual->primary_business_location_id],
                $this->addressAttributesFromRequest($request->array('primaryBusinessLocation'))
            );

            $individual->primary_business_location_id = $primaryBusinessLocation->id;
        }

        $individual->save();

        return IndividualData::fromIndividual($individual);
    }

    private function addressAttributesFromRequest(array $address): array
    {
        return [
            'street_number' => $address['streetNumber'] ?? null,
            'street_name' => $address['streetName'] ?? null,
            'street_type' => $address['streetType'] ?? null,
            'suburb' => $address['suburb'] ?? null,
            'state' => State::tryFrom($address['state'] ?? null),
            'postcode' => $address['postcode'] ?? null,
        ];
    }
}
