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

use function Illuminate\Support\defer;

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
        bool $deferMyCrmSync = true,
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

        $individual = Individual::create([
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

        $this->syncWithMyCrm($individual, $marketingConsent, $deferMyCrmSync);

        return $individual;
    }

    /**
     * Create the individual in MyCRM if the owner has a MyCRM account.
     */
    private function syncWithMyCrm(Individual $individual, bool $marketingConsent, bool $deferMyCrmSync): void
    {
        if (blank($individual->owner?->mycrm_id)) {
            return;
        }

        $syncMyCrm = function () use ($individual, $marketingConsent): void {
            $mycrmId = rescue(fn () => $this->syncIndividualWithMyCrm->createPerson(
                adviserId: (int) $individual->owner->mycrm_id,
                data: CreatePersonData::fromIndividual($individual, $marketingConsent)
            ));

            if (filled($mycrmId)) {
                $individual->update(['mycrm_id' => $mycrmId]);
            }
        };

        $deferMyCrmSync ? defer($syncMyCrm) : $syncMyCrm();
    }
}
