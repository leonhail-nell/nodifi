<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enums;

enum ApiGroup: string
{
    case Businesses = 'Application Forms - Businesses';

    case CommercialScenarios = 'Application Forms - Commercial Scenarios';

    case CreditPapers = 'Application Forms - Credit Papers';

    case Enquiry = 'Application Forms - Enquiry';

    case Feasibility = 'Application Forms - Feasibility';

    case People = 'Application Forms - People';

    case PreferencesAndPriorities = 'Application Forms - Preferences and Priorities';

    case RoleTree = 'Application Forms - Role Tree';

    case Calculations = 'Application Forms - Calculators';
}
