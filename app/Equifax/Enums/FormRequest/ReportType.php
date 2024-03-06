<?php

declare(strict_types=1);

namespace App\Equifax\Enums\FormRequest;

enum ReportType: string
{
    case WhatIf = 'What If';

    case Behavioural = 'Behavioural';
}
