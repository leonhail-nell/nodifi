<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Contacts\People;

use App\MyCRM\Data;
use App\MyCRM\Enums\Gender;
use DateTime;
use Symfony\Component\Serializer\Attribute\SerializedPath;

final class CreatePersonData extends Data
{
    public function __construct(
        public string $email,
        public string $firstName,
        public string $middleName,
        public string $lastName,
        public string $mobilePhone,
        public string $preferredName,
        public DateTime|string $dateOfBirth,
        public string $title,
        public Gender $gender = Gender::Unknown,
        #[SerializedPath('[consentOptions][consentMarketing]')]
        public bool $consentMarketing = false,
        #[SerializedPath('[consentOptions][electronicMessaging]')]
        public bool $electronicMessaging = false,
        #[SerializedPath('[consentOptions][privacyActSigned]')]
        public bool $privacyActSigned = false,
        #[SerializedPath('[consentOptions][thirdPartyDisclosure]')]
        public bool $thirdPartyDisclosure = false,
    ) {}
}
