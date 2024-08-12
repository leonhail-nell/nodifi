<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Enum\Values\Form;

enum ReferralType: int
{
    case MyCrmTickFlick = 1;

    case MyCrmHybrid = 2;

    case MyCrmCoPilot = 3;

    public function toForm(): Form
    {
        return match ($this) {
            self::MyCrmTickFlick => Form::myCrmTickFlick(),
            self::MyCrmHybrid => Form::tickNFlick(), // Supports existing referral modal
            self::MyCrmCoPilot => Form::myCrmCoPilot(),
        };
    }
}
