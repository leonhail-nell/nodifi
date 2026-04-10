<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Crm\Data\IntroducerData;
use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Data\FullAddress;
use App\Jobs\Crm\SyncIndividualWithMyCrmJob;
use App\Models\Application\Address;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use App\Values\AustralianPhoneNumber;
use Carbon\CarbonInterface;

final readonly class CreateIndividual
{
    public function __construct(
        private CheckForDuplicates $checkForDuplicates,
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
        ?IntroducerData $introducer = null,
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
            ...($introducer?->toArray() ?? []),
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

        $this->syncWithMyCrm($individual, $deferMyCrmSync);

        return $individual;
    }

    private function syncWithMyCrm(Individual $individual, bool $deferMyCrmSync): void
    {
        if ($deferMyCrmSync) {
            SyncIndividualWithMyCrmJob::dispatch($individual);

            return;
        }

        SyncIndividualWithMyCrmJob::dispatchSync($individual);

        $individual->refresh();
    }
}
