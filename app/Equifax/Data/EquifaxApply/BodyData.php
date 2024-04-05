<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Data\Data;
use App\Equifax\Requests\EquifaxApplyFormRequest;

abstract class BodyData extends Data
{
    abstract public static function fromRequest(EquifaxApplyFormRequest $request);
}
