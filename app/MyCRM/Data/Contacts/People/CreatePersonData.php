<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\People;

use App\Models\Crm\Individual;
use App\MyCRM\Data;
use App\MyCRM\Data\AddressData;
use App\MyCRM\Enums\Gender;
use App\Salesforce\Data\ContactData;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Attribute\SerializedPath;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

final class CreatePersonData extends Data
{
    /**
     * MyCRM requires a non-empty mobile phone number to create a person.
     * This fallback is used when no phone number is available.
     */
    public const string FALLBACK_MOBILE_PHONE = '0400000000';

    /**
     * @param  \App\MyCRM\Data\AddressData[]  $addresses
     */
    public function __construct(
        public string $email,
        public int $allocatedAdviserId,
        public ?Gender $gender,
        public string $mobilePhone,
        public string $firstName,
        public string $middleName,
        public string $lastName,
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public ?CarbonInterface $dateOfBirth,
        public array $addresses,
        public string $title = '',
        #[SerializedPath('[consentOptions][consentMarketing]')]
        public bool $consentMarketing = false,
        #[SerializedPath('[consentOptions][electronicMessaging]')]
        public bool $electronicMessaging = false,
        #[SerializedPath('[consentOptions][privacyActSigned]')]
        public bool $privacyActSigned = false,
        #[SerializedPath('[consentOptions][thirdPartyDisclosure]')]
        public bool $thirdPartyDisclosure = false,
    ) {
        $this->mobilePhone = filled($mobilePhone) ? $mobilePhone : self::FALLBACK_MOBILE_PHONE;
    }

    public static function fromArray(array $parameters): static
    {
        return new self(
            email: $parameters['email'] ?? '',
            allocatedAdviserId: $parameters['allocatedAdviserId'] ?? 0,
            gender: Gender::tryFrom($parameters['gender'] ?? ''),
            mobilePhone: $parameters['mobilePhone'] ?? '',
            firstName: $parameters['firstName'] ?? '',
            middleName: $parameters['middleName'] ?? '',
            lastName: $parameters['lastName'] ?? '',
            dateOfBirth: ($date = $parameters['dateOfBirth'] ?? '') ? Date::parse($date) : null,
            title: $parameters['title'] ?? '',
            addresses: array_map(AddressData::fromArray(...), $parameters['addresses'] ?? []),
        );
    }

    public static function fromIndividual(Individual $individual, bool $marketingConsent = false): static
    {
        return new self(
            email: (string) $individual->email,
            allocatedAdviserId: (int) $individual->owner?->mycrm_id,
            gender: null,
            mobilePhone: (string) $individual->phone?->value(),
            firstName: (string) $individual->first_name,
            middleName: (string) $individual->middle_name,
            lastName: (string) $individual->last_name,
            dateOfBirth: $individual->date_of_birth,
            title: '',
            addresses: [],
            consentMarketing: $marketingConsent,
        );
    }

    public static function fromNodifiCrm(ContactData $data): static
    {
        return new self(
            email: (string) $data->email,
            allocatedAdviserId: 0,
            gender: null,
            mobilePhone: (string) $data->mobilePhone,
            firstName: (string) $data->firstName,
            middleName: (string) $data->middleName,
            lastName: (string) $data->lastName,
            dateOfBirth: $data->birthdate,
            title: (string) $data->title,
            addresses: [],
            consentMarketing: $data->optedOutOfEmail === false,
        );
    }

    public function withAdviserId(int $adviserId): static
    {
        return tap(clone $this, function (CreatePersonData $data) use ($adviserId) {
            $data->allocatedAdviserId = $adviserId;
        });
    }
}
