<?php

declare(strict_types=1);

namespace App\Equifax\Exceptions;

use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\InterfaceScoreCard;
use InvalidArgumentException;

class ScoreCardException extends InvalidArgumentException
{
    public static function invalidBehaviouralReport(
        InterfaceScoreCard $scorecard,
        PermissionType $permission,
    ): static {
        return new static(vsprintf('The scorecard `%s` is not supported for the `Behavioural` report and `%s` permission type combination.', [
            $scorecard->value,
            $permission->value,
        ]));
    }
}
