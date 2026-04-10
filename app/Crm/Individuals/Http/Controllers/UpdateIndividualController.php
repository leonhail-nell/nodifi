<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Data\IntroducerData;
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
            residentialAddress: filled($request->array('residentialAddress'))
                ? FullAddress::fromArray($request->array('residentialAddress'))
                : null,
            postalAddress: filled($request->array('postalAddress'))
                ? FullAddress::fromArray($request->array('postalAddress'))
                : null,
            abn: $request->input('abn'),
            legalEntityName: $request->input('legalEntityName'),
            businessName: $request->input('businessName'),
            primaryBusinessLocation: filled($request->array('primaryBusinessLocation'))
                ? FullAddress::fromArray($request->array('primaryBusinessLocation'))
                : null,
            website: $request->input('website'),
            abnRegistrationDate: $request->date('abnRegistrationDate'),
            gstRegistrationDate: $request->date('gstRegistrationDate'),
            businessBackground: $request->input('businessBackground'),
            introducer: new IntroducerData(
                agreementType: $request->enum('introducerAgreementType', IntroducerAgreementType::class),
                category: $request->enum('introducerCategory', IntroducerCategory::class),
                otherCategory: $request->input('introducerOtherCategory'),
                primaryEmail: $request->input('introducerPrimaryEmail'),
                secondaryEmail: $request->input('introducerSecondaryEmail'),
                bankAccountName: $request->input('introducerBankAccountName'),
                bankAccountBsb: $request->input('introducerBankAccountBsb'),
                bankAccountNumber: $request->input('introducerBankAccountNumber'),
            ),
        );

        return IndividualData::fromIndividual($updated);
    }
}
