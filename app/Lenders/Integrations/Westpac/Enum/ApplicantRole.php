<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Part;

enum ApplicantRole: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case Borrower = 'Borrower';

    case Guarantor = 'Guarantor';

    case Director = 'Director';

    case Trustee = 'Trustee';

    case Shareholder = 'Shareholder';

    case Beneficiary = 'Beneficiary';

    case AuthorisedSignatory = 'AuthorisedSignatory';

    case BeneficialOwner = 'BeneficialOwner';

    public static function map(): array
    {
        return [
            Part::applicant()->value => self::Borrower->value,
            Part::beneficialOwner()->value => self::BeneficialOwner->value,
            Part::director()->value => self::Director->value,
            Part::guarantor()->value => self::Guarantor->value,
            Part::partner()->value => self::Guarantor->value,
            Part::trustee()->value => self::Trustee->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Part::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::AuthorisedSignatory => 'Authorised Signatory',
            self::BeneficialOwner => 'Beneficial Owner',
            default => $this->value
        };
    }
}
