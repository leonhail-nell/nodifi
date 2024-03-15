<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enums;

enum ApiGroup: string
{
    case Enquiry = 'Application Forms - Enquiry';

    case People = 'Application Forms - People';

    case RoleTree = 'Application Forms - Role Tree';
}
