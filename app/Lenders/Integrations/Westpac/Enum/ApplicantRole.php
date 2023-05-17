<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum ApplicantRole: string implements HasLabel
{
    use Labellable;

    case Borrower = 'Borrower';

    case Guarantor = 'Guarantor';

    case Director = 'Director';

    case Trustee = 'Trustee';

    case Shareholder = 'Shareholder';

    case Beneficiary = 'Beneficiary';

    case AuthorisedSignatory = 'AuthorisedSignatory';

    case BeneficialOwner = 'BeneficialOwner';

    public function label(): string
    {
        return match ($this) {
            static::AuthorisedSignatory => 'Authorised Signatory',
            static::BeneficialOwner => 'Beneficial Owner',
            default => $this->value
        };
    }
}
