<?php

declare(strict_types=1);

namespace App\Models\Salesforce;

enum CreditRepOrEmployee: string
{
    case CreditRepresentative = 'Authorised Credit Rep';

    case Employee = 'Employee';
}
