<?php

declare(strict_types=1);

namespace Tests\Unit\Enum\Lender;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Frequency;

enum BasicFrequency implements Nodifiable
{
    use MapsToLender;

    case Weekly;

    case Fortnightly;

    case Monthly;

    public static function map(): array
    {
        return [
            Frequency::weekly()->value => self::Weekly->name,
            Frequency::fortnightly()->value => self::Fortnightly->name,
            Frequency::monthly()->value => self::Monthly->name,
        ];
    }

    public function nodifiEnum(): string
    {
        return Frequency::class;
    }
}
