<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Actions\MyCrm\SyncIndividualWithMyCrm;
use App\Crm\Actions\ConfigurePartnerPortal;
use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\Data\FullAddress;
use App\Models\Application\Address;
use App\Models\Crm\Individual;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Data\Contacts\People\UpdatePersonData;
use App\User;
use App\Values\AustralianPhoneNumber;
use Carbon\CarbonInterface;

use function Illuminate\Support\defer;

final readonly class UpdateIndividual
{
    public function __construct(
        private ConfigurePartnerPortal $configurePartnerPortal,
        private SyncIndividualWithMyCrm $syncIndividualWithMyCrm,
    ) {}

    public function __invoke(
        Individual $individual,
        string $firstName,
        string $lastName,
        bool $isSoleTrader,
        ?string $middleName = null,
        ?string $preferredName = null,
        ?string $phone = null,
        ?string $email = null,
        ?CarbonInterface $dateOfBirth = null,
        ?FullAddress $residentialAddress = null,
        ?FullAddress $postalAddress = null,
        ?string $abn = null,
        ?string $legalEntityName = null,
        ?string $businessName = null,
        ?FullAddress $primaryBusinessLocation = null,
        ?string $website = null,
        ?CarbonInterface $abnRegistrationDate = null,
        ?CarbonInterface $gstRegistrationDate = null,
        ?string $businessBackground = null,
        ?IntroducerAgreementType $introducerAgreementType = null,
        ?IntroducerCategory $introducerCategory = null,
        ?string $introducerOtherCategory = null,
        ?string $introducerPrimaryEmail = null,
        ?string $introducerSecondaryEmail = null,
        ?string $introducerBankAccountName = null,
        ?string $introducerBankAccountBsb = null,
        ?string $introducerBankAccountNumber = null,
        bool $marketingConsent = false,
        ?User $ownedByUser = null,
        bool $deferMyCrmSync = true,
    ): Individual {
        $attributes = [
            'first_name' => $firstName,
            'middle_name' => $middleName,
            'last_name' => $lastName,
            'preferred_name' => $preferredName,
            'phone' => filled($phone)
                ? AustralianPhoneNumber::make($phone)
                : null,
            'email' => $email,
            'date_of_birth' => $dateOfBirth,
            'is_sole_trader' => $isSoleTrader,
            'abn' => $abn,
            'legal_entity_name' => $legalEntityName,
            'business_name' => $businessName,
            'website' => $website,
            'abn_registration_date' => $abnRegistrationDate,
            'gst_registration_date' => $gstRegistrationDate,
            'business_background' => $businessBackground,
            'introducer_agreement_type' => $introducerAgreementType,
            'introducer_category' => $introducerCategory,
            'introducer_other_category' => $introducerOtherCategory,
            'introducer_primary_email' => $introducerPrimaryEmail,
            'introducer_secondary_email' => $introducerSecondaryEmail,
            'introducer_bank_account_name' => $introducerBankAccountName,
            'introducer_bank_account_bsb' => $introducerBankAccountBsb,
            'introducer_bank_account_number' => $introducerBankAccountNumber,
            'marketing_consent' => $marketingConsent,
        ];

        if (! is_null($ownedByUser)) {
            $attributes['owning_user_id'] = $ownedByUser->id;
        }

        $individual->update($attributes);

        if (! is_null($residentialAddress)) {
            $residentialAddressModel = Address::updateOrCreate(
                ['id' => $individual->residential_address_id],
                $this->addressAttributesFromDto($residentialAddress)
            );

            $individual->residential_address_id = $residentialAddressModel->id;
        }

        if (! is_null($postalAddress)) {
            $postalAddressModel = Address::updateOrCreate(
                ['id' => $individual->postal_address_id],
                $this->addressAttributesFromDto($postalAddress)
            );

            $individual->postal_address_id = $postalAddressModel->id;
        }

        if (! is_null($primaryBusinessLocation)) {
            $primaryBusinessLocationModel = Address::updateOrCreate(
                ['id' => $individual->primary_business_location_id],
                $this->addressAttributesFromDto($primaryBusinessLocation)
            );

            $individual->primary_business_location_id = $primaryBusinessLocationModel->id;
        }

        $individual->save();

        $this->configurePartnerPortal->__invoke($individual);

        $individual->refresh();

        $deferMyCrmSync
            ? defer(fn () => $this->syncWithMyCrm($individual))
            : $this->syncWithMyCrm($individual);

        return $individual;
    }

    private function syncWithMyCrm(Individual $individual): void
    {
        if (blank($individual->owner?->mycrm_id)) {
            return;
        }

        if (blank($individual->mycrm_id)) {
            $mycrmId = rescue(
                fn () => $this->syncIndividualWithMyCrm->createPerson(
                    adviserId: (int) $individual->owner->mycrm_id,
                    data: CreatePersonData::fromIndividual($individual),
                ),
            );

            if (filled($mycrmId)) {
                $individual->update(['mycrm_id' => $mycrmId]);
            }

            return;
        }

        rescue(
            fn () => $this->syncIndividualWithMyCrm->updatePerson(
                mycrmId: $individual->mycrm_id,
                adviserId: (int) $individual->owner->mycrm_id,
                data: UpdatePersonData::fromIndividual($individual),
            ),
        );
    }

    /**
     * @return array{unit_number: ?string, street_number: ?string, street_name: ?string, street_type: ?string, suburb: ?string, state: ?string, postcode: ?string, country: ?string}
     */
    private function addressAttributesFromDto(FullAddress $address): array
    {
        return [
            'unit_number' => $address->unitNumber,
            'street_number' => $address->streetNumber,
            'street_name' => $address->streetName,
            'street_type' => $address->streetType,
            'suburb' => $address->suburb,
            'state' => $address->state,
            'postcode' => $address->postcode,
            'country' => $address->country,
        ];
    }
}
