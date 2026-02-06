<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Individuals\Actions\UpdateIndividual;
use App\Crm\Individuals\Data\Responses\IndividualData;
use App\Crm\Individuals\Http\Requests\UpdateIndividualRequest;
use App\Data\FullAddress;
use App\Models\Crm\Individual;

final readonly class UpdateIndividualController
{
    public function __construct(
        private UpdateIndividual $updateIndividual,
    ) {}

    public function __invoke(
        UpdateIndividualRequest $request,
        Individual $individual,
    ) {
        $updated = $this->updateIndividual->__invoke(
            individual: $individual,
            firstName: $request->input('firstName'),
            middleName: $request->input('middleName'),
            lastName: $request->input('lastName'),
            preferredName: $request->input('preferredName'),
            phone: $request->input('phone'),
            email: $request->input('email'),
            dateOfBirth: $request->date('dateOfBirth'),
            isSoleTrader: $request->boolean('isSoleTrader'),
            residentialAddress: $this->prepareAddressDto($request->array('residentialAddress')),
            postalAddress: $this->prepareAddressDto($request->array('postalAddress')),
            abn: $request->input('abn'),
            legalEntityName: $request->input('legalEntityName'),
            businessName: $request->input('businessName'),
            primaryBusinessLocation: $this->prepareAddressDto($request->array('primaryBusinessLocation')),
            website: $request->input('website'),
            abnRegistrationDate: $request->date('abnRegistrationDate'),
            gstRegistrationDate: $request->date('gstRegistrationDate'),
            businessBackground: $request->input('businessBackground'),
            introducerAgreementType: $request->enum('introducerAgreementType', IntroducerAgreementType::class),
            introducerCategory: $request->enum('introducerCategory', IntroducerCategory::class),
            introducerOtherCategory: $request->input('introducerOtherCategory'),
            introducerPrimaryEmail: $request->input('introducerPrimaryEmail'),
            introducerSecondaryEmail: $request->input('introducerSecondaryEmail'),
            introducerBankAccountName: $request->input('introducerBankAccountName'),
            introducerBankAccountBsb: $request->input('introducerBankAccountBsb'),
            introducerBankAccountNumber: $request->input('introducerBankAccountNumber'),
        );

        return IndividualData::fromIndividual($updated);
    }

    /**
     * Convert validated address array to FullAddress DTO
     */
    private function prepareAddressDto(array $address): ?FullAddress
    {
        if (empty($address)) {
            return null;
        }

        return FullAddress::fromArray($address);
    }
}
