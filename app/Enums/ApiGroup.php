<?php

declare(strict_types=1);

namespace App\Enums;

enum ApiGroup: string
{
    case AccountSettings = 'Account Settings';

    case AssetsAndLiabilities = 'ApplicationForms - Assets and Liabilities';

    case Businesses = 'Application Forms - Businesses';

    case Calculations = 'Application Forms - Calculators';

    case CommercialScenarios = 'Application Forms - Commercial Scenarios';

    case CreditPapers = 'Application Forms - Credit Papers';

    case Enquiry = 'Application Forms - Enquiry';

    case Expenses = 'Application Forms - Expenses';

    case Feasibility = 'Application Forms - Feasibility';

    case Incomes = 'Application Forms - Incomes';

    case PartnerPortalReferrals = 'Partner Portal - Referrals';

    case People = 'Application Forms - People';

    case PreferencesAndPriorities = 'Application Forms - Preferences and Priorities';

    case References = 'Application Forms - References';

    case ReferralHubs = 'Referral Hubs';

    case ReferralHubAgreements = 'Referral Hubs - Agreements';

    case ReferralHubsOwned = 'Referral Hubs - Owned';

    case RoleTree = 'Application Forms - Role Tree';
}
