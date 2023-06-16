<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address;

use Spatie\DataTransferObject\DataTransferObject;

final class GovernmentHousingContact extends DataTransferObject
{
    public string $contactName;

    public ?string $fax;

    public ?string $title;
}
