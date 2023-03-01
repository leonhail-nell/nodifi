<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant;

use App\Models\Application\Person;
use Spatie\DataTransferObject\DataTransferObject;

final class Contact extends DataTransferObject
{
    public ?string $alternativeEmail;

    public ?string $alternativePhone;

    public string $email;

    public ?string $faxAreaCode;

    public ?string $faxNumber;

    public ?string $homeAreaCode;

    public ?string $homePhone;

    public string $mobile;

    public ?string $workAreaCode;

    public ?string $workExtension;

    public ?string $workPhone;

    public static function fromModel(Person $person): self
    {
        return new static([
            'email' => $person->email,
            'mobile' => $person->mobile_phone,
        ]);
    }
}
