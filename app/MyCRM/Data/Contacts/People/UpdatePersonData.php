<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\People;

use App\Models\Crm\Individual;
use App\MyCRM\Data;
use App\MyCRM\Enums\Gender;
use App\Salesforce\Data\ContactData;
use Carbon\CarbonInterface;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Attribute\SerializedPath;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

final class UpdatePersonData extends Data
{
    /**
     * MyCRM requires a non-empty mobile phone number to update a person.
     * This fallback is used when no phone number is available.
     */
    public const string FALLBACK_MOBILE_PHONE = '0400000000';

    public function __construct(
        public string $email,
        public string $mobilePhone,
        public string $firstName,
        public string $middleName,
        public string $lastName,
        #[Context([DateTimeNormalizer::FORMAT_KEY => 'Y-m-d'])]
        public ?CarbonInterface $dateOfBirth,
        public ?string $title = null,
        public ?Gender $gender = Gender::Unknown,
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

    public static function fromIndividual(Individual $individual): static
    {
        return new self(
            email: (string) $individual->email,
            mobilePhone: $individual->phone?->value() ?? '',
            firstName: (string) $individual->first_name,
            middleName: (string) $individual->middle_name,
            lastName: (string) $individual->last_name,
            dateOfBirth: $individual->date_of_birth,
            consentMarketing: $individual->marketing_consent,
        );
    }

    public static function fromNodifiCrm(ContactData $data): static
    {
        return new self(
            email: (string) $data->email,
            mobilePhone: (string) $data->mobilePhone,
            firstName: (string) $data->firstName,
            middleName: (string) $data->middleName,
            lastName: (string) $data->lastName,
            dateOfBirth: $data->birthdate,
            title: $data->title,
            gender: null,
            consentMarketing: $data->optedOutOfEmail === false,
        );
    }
}
