<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Employment\StandardEmployment;

use App\Models\Application\Income;
use Spatie\DataTransferObject\DataTransferObject;

final class PointOfContact extends DataTransferObject
{
    public string $name;

    public ?string $phone;

    public static function fromIncome(Income $income): ?self
    {
        if (empty($income->employer_contact_phone)) {
            return null;
        }

        return new self([
            'name' => $income->employment_contact_person,
            'phone' => $income->employer_contact_phone,
        ]);
    }
}
