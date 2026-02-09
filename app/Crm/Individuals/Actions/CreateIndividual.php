<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Actions;

use App\Crm\Individuals\Exceptions\UnacknowledgedDuplicateIndividualException;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Values\AustralianPhoneNumber;
use Carbon\CarbonInterface;

final readonly class CreateIndividual
{
    public function __construct(
        private CheckForDuplicates $checkForDuplicates,
    ) {}

    public function __invoke(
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

        return Individual::create([
            'owning_broker_group_id' => $ownedByBrokerGroup->id,
            'first_name' => $firstName,
            'middle_name' => $middleName,
            'preferred_name' => $preferredName,
            'last_name' => $lastName,
            'phone' => filled($phone) ? AustralianPhoneNumber::make($phone) : null,
            'email' => $email,
            'is_sole_trader' => false,
            'external_id' => $externalId,
            'date_of_birth' => $dateOfBirth,
            'marketing_consent' => $marketingConsent,
        ]);
    }
}
