<?php

declare(strict_types=1);

namespace App\Enums;

use ArchTech\Enums\Options;

enum Platform: string
{
    use Options;

    case Afx = 'Asset Finance Exchange';

    case IntroducerPortal = 'Introducer Portal';

    case Nodifi = 'Nodifi';

    private const string AFX_ID = '1052473020231610368';

    private const string NODIFI_ID = '1052472990867288064';

    private const string INTRODUCER_PORTAL_ID = '1052473021523456000';

    public function id(): string
    {
        return match ($this) {
            self::Afx => self::AFX_ID,
            self::IntroducerPortal => self::INTRODUCER_PORTAL_ID,
            self::Nodifi => self::NODIFI_ID,
        };
    }
}
