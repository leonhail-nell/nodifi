<?php

declare(strict_types=1);

namespace App\NodifiCRM\Data;

use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Contracts\Support\Arrayable;

final readonly class IntroducerContact implements Arrayable
{
    public function __construct(
        private ?string $accountId,
        private ?string $recordTypeId,
        private ?string $ownerId,
        private ?string $id,
        private ?string $firstName,
        private ?string $lastName,
        private ?string $email,
        private ?string $state,
        private ?AustralianPhoneNumber $phone,
    ) {}

    public static function fromIntroducerUserOwnerAccountAndRecord(User $introducer, string $ownerId, string $accountId, string $recordId): self
    {
        return new self(
            accountId: $accountId,
            recordTypeId: $recordId,
            ownerId: $ownerId,
            id: $introducer->id,
            firstName: $introducer->first_name,
            lastName: $introducer->last_name,
            email: $introducer->email,
            state: $introducer->state,
            phone: AustralianPhoneNumber::make($introducer->phone ?: ''),
        );
    }

    public function toArray(): array
    {
        return [
            'AccountId' => $this->accountId,
            'RecordTypeId' => $this->recordTypeId,
            'OwnerId' => $this->ownerId,
            'NodifiID__c' => $this->id,
            'FirstName' => $this->firstName,
            'LastName' => $this->lastName,
            'Email' => $this->email,
            'OtherState' => $this->state,
            'IsIntroducer__c' => true,
            ...array_filter([
                $this->phone?->isMobile() ? 'MobilePhone' : 'Phone' => $this->phone?->value(),
            ]),
        ];
    }
}
