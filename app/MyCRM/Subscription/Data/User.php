<?php

declare(strict_types=1);

namespace App\MyCRM\Subscription\Data;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

final readonly class User
{
    public function __construct(
        public string $firstName,
        public string $lastName,
        public string $email,
        public string $partnerRefNumber,
        public bool $introducer,
        public bool $support,
        public bool $groupManager,
        public bool $active,
        public ?string $phone = null,
        public ?CarbonInterface $birthDate = null,
        public ?string $middleName = null,
        public ?string $preferredName = null,
        public ?string $jobTitle = null,
        public ?string $contractorAbn = null,
        public ?string $acrNumber = null,
        public ?string $creditRepEmployee = null,
        public ?string $brokerManager = null,
    ) {}

    /**
     * @param  array<string, string|bool>  $user
     */
    public static function fromArray(array $user): User
    {
        return new self(
            firstName: $user['firstName'],
            lastName: $user['lastName'],
            email: $user['email'],
            partnerRefNumber: $user['partnerRefNumber'],
            introducer: $user['introducer'],
            support: $user['support'],
            groupManager: $user['groupManager'],
            active: (bool) $user['active'],
            phone: $user['phone'],
            birthDate: $user['birthDate'] ? Carbon::make($user['birthDate']) : null,
            middleName: $user['middleName'] ?? null,
            preferredName: $user['preferredName'] ?? null,
            jobTitle: $user['jobTitle'] ?? null,
            contractorAbn: $user['contractorAbn'] ?? null,
            acrNumber: $user['acrNumber'] ?? null,
            creditRepEmployee: $user['creditRepEmployee'] ?? null,
            brokerManager: $user['brokerManager'] ?? null,
        );
    }
}
