<?php

namespace App\Models\Salesforce;

enum CreditAuthorityType: string
{
    case CreditRepresentitive = 'Authorised Credit Representative';

    case CreditLicenseHolder = 'Australian Credit License';
}
