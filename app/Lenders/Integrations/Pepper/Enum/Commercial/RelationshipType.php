<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Commercial;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Part;

enum RelationshipType: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case proprietor = 'Proprietor';

    case partner = 'Partner';

    case trustee = 'Trustee';

    case guarantor = 'Guarantor';

    public static function map(): array
    {
        return [
            Part::trustee()->value => self::trustee->value,
            Part::director()->value => self::guarantor->value,
            Part::guarantor()->value => self::guarantor->value,
            Part::partner()->value => self::partner->value,
            Part::applicant()->value => self::proprietor->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Part::class;
    }
}
