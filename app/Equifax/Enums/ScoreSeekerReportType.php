<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

enum ScoreSeekerReportType: string
{
    case WhatIf = 'What If';

    case Behavioural = 'Behavioural';
}
