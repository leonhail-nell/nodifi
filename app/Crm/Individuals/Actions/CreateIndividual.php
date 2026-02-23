<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Actions\MyCrm\SyncIndividualWithMyCrm;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Data\FullAddress;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\User;
use App\Values\AustralianPhoneNumber;
use Carbon\CarbonInterface;

final readonly class CreateIndividual
{
    public function __construct(
        private CheckForDuplicates $checkForDuplicates,
        private SyncIndividualWithMyCrm $syncIndividualWithMyCrm,
    ) {}

    public function __invoke(
        User $ownedByUser,
        Group $ownedByBrokerGroup,
        string $firstName,
        string $lastName,
        bool $duplicatesChecked = false,
        ?string $middleName = null,
        ?string $preferredName = null,
        ?string $phone = null,
        ?string $email = null,
        ?string $externalId = null,
        ?CarbonInterface $dateOfBirth = null,
        bool $marketingConsent = false,
        bool $isSoleTrader = false,
        ?FullAddress $residentialAddress = null,
        ?FullAddress $postalAddress = null,
        ?string $abn = null,
        ?string $businessName = null,
        ?string $website = null,
        ?CarbonInterface $abnRegistrationDate = null,
        ?CarbonInterface $gstRegistrationDate = null,
    ): Individual {
        $hasDuplicates = $this->checkForDuplicates->__invoke(
            ownedByBrokerGroup: $ownedByBrokerGroup,
            firstName: $firstName,
            lastName: $lastName,
            phone: $phone,
            email: $email,
        )->isNotEmpty();

        if ($hasDuplicates && ! $duplicatesChecked) {
            throw new UnacknowledgedDuplicateIndividualException();
        }

        $mycrmId = $this->createInMyCrm(
            ownedByUser: $ownedByUser,
            firstName: $firstName,
            lastName: $lastName,
            middleName: $middleName,
            phone: $phone,
            email: $email,
            dateOfBirth: $dateOfBirth,
            marketingConsent: $marketingConsent,
        );

        $individual = Individual::create([
            'mycrm_id' => $mycrmId,
            'owning_user_id' => $ownedByUser->id,
            'owning_broker_group_id' => $ownedByBrokerGroup->id,
            'first_name' => $firstName,
            'middle_name' => $middleName,
            'preferred_name' => $preferredName,
            'last_name' => $lastName,
            'phone' => filled($phone) ? AustralianPhoneNumber::make($phone) : null,
            'email' => $email,
            'is_sole_trader' => $isSoleTrader,
            'abn' => $abn,
            'external_id' => $externalId,
            'date_of_birth' => $dateOfBirth,
            'marketing_consent' => $marketingConsent,
            'business_name' => $businessName,
            'website' => $website,
            'abn_registration_date' => $abnRegistrationDate,
            'gst_registration_date' => $gstRegistrationDate,
        ]);

        if (filled($residentialAddress)) {
            $individual->residentialAddress()->associate(
                Address::create($residentialAddress->toArray())
            )->save();
        }

        if (filled($postalAddress)) {
            $individual->postalAddress()->associate(
                Address::create($postalAddress->toArray())
            )->save();
        }

        return $individual;
    }

    /**
     * Create the individual in MyCRM if the owner has a MyCRM account.
     *
     * @return int|null The MyCRM person ID, or null if not synced
     */
    private function createInMyCrm(
        User $ownedByUser,
        string $firstName,
        string $lastName,
        ?string $middleName,
        ?string $phone,
        ?string $email,
        ?CarbonInterface $dateOfBirth,
        bool $marketingConsent,
    ): ?int {
        if (blank($ownedByUser->mycrm_id)) {
            return null;
        }

        return $this->syncIndividualWithMyCrm->createPerson(
            adviserId: (int) $ownedByUser->mycrm_id,
            data: new CreatePersonData(
                email: $email ?? '',
                allocatedAdviserId: (int) $ownedByUser->mycrm_id,
                gender: null,
                mobilePhone: $phone ?? '',
                firstName: $firstName,
                middleName: $middleName ?? '',
                lastName: $lastName,
                dateOfBirth: $dateOfBirth,
                addresses: [],
                consentMarketing: $marketingConsent,
            ),
        );
    }
}
