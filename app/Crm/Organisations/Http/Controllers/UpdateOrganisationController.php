<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Crm\Organisations\Data\Responses\OrganisationData;
use App\Crm\Organisations\Http\Requests\UpdateOrganisationRequest;
use App\Enums\TrustType;
use App\Models\Application\Address;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\State;
use App\Values\AustralianPhoneNumber;
use Illuminate\Validation\ValidationException;

class UpdateOrganisationController
{
    public function __invoke(
        UpdateOrganisationRequest $request,
        Organisation $organisation,
        CheckForDuplicates $checkForDuplicates,
    ) {
        $hasAllowableDuplicates = $checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                abn: $request->input('abn'),
                acn: $request->input('acn'),
                legalName: $request->input('legalName'),
                businessName: $request->input('businessName'),
            )
            ->filter(fn ($item) => $item->id !== $organisation->id)
            ->isNotEmpty();

        $hasDuplicates = $checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $request->authenticatedUser()->defaultGroupOrFail(),
                abn: $request->input('abn'),
                acn: $request->input('acn'),
            )
            ->filter(fn ($item) => $item->id !== $organisation->id)
            ->isNotEmpty();

        throw_if(
            condition: $hasDuplicates || ($hasAllowableDuplicates && ! $request->boolean('duplicatesChecked')),
            exception: ValidationException::withMessages([
                'duplicatesChecked' => 'The duplicates checked field must be accepted as this organisation has duplicates.',
            ])
        );

        $organisation->update([
            'owning_broker_group_id' => $request->authenticatedUser()->defaultGroupOrFail()->id,
            'kind_id' => Kinds\Business::from($request->input('entityType')),
            'trust_type' => TrustType::tryFromNull($request->input('trustType')),
            'abn' => $request->input('abn'),
            'acn' => $request->input('acn'),
            'legal_name' => $request->input('legalName'),
            'business_name' => $request->input('businessName'),
            'website' => $request->input('website'),
            'phone' => $request->filled('phone')
                ? AustralianPhoneNumber::make($request->input('phone'))
                : null,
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

        if (! empty($request->array('primaryBusinessLocation'))) {
            $primaryBusinessLocation = Address::updateOrCreate(
                attributes: ['id' => $organisation->primary_business_location_id],
                values: [
                    'street_number' => $request->input('primaryBusinessLocation.streetNumber'),
                    'street_name' => $request->input('primaryBusinessLocation.streetName'),
                    'street_type' => $request->input('primaryBusinessLocation.streetType'),
                    'suburb' => $request->input('primaryBusinessLocation.suburb'),
                    'state' => State::whenFilled($request->input('primaryBusinessLocation.state')),
                    'postcode' => $request->input('primaryBusinessLocation.postcode'),
                ]
            );

            $organisation->primary_business_location_id = $primaryBusinessLocation->id;
        }

        $organisation->save();

        return OrganisationData::fromOrganisation($organisation);
    }
}
