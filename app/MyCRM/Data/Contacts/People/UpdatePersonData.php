<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\People;

use App\MyCRM\Data;
use App\MyCRM\Enums\Gender;
use App\Salesforce\Data\ContactData;
use Carbon\CarbonInterface;
use Symfony\Component\Serializer\Attribute\Context;
use Symfony\Component\Serializer\Attribute\SerializedPath;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;

final class UpdatePersonData extends Data
{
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
    ) {}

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
