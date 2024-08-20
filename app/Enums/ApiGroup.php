<?php

declare(strict_types=1);

namespace App\Enums;

enum ApiGroup: string
{
    case AccountSettings = 'Account Settings';

    case ApplicationFormsApplications = 'Application Forms - Applications';

    case ApplicationFormsAssetsAndLiabilities = 'Application Forms - Assets and Liabilities';

    case ApplicationFormsBusinesses = 'Application Forms - Businesses';

    case ApplicationFormsCalculations = 'Application Forms - Calculations';

    case ApplicationFormsCommercialScenarios = 'Application Forms - Commercial Scenarios';

    case ApplicationFormsCommercialAsset = 'Application Forms - Commercial Asset';

    case ApplicationFormsCreditPapers = 'Application Forms - Credit Papers';

    case ApplicationFormsEnquiry = 'Application Forms - Enquiry';

    case ApplicationFormsExpenses = 'Application Forms - Expenses';

    case ApplicationFormsFeasibility = 'Application Forms - Feasibility';

    case ApplicationFormsIncomes = 'Application Forms - Incomes';

    case ApplicationFormsPeople = 'Application Forms - People';

    case ApplicationFormsPreferencesAndPriorities = 'Application Forms - Preferences and Priorities';

    case ApplicationFormsReferences = 'Application Forms - References';

    case ApplicationFormsRoleTree = 'Application Forms - Role Tree';

    case Enablement = 'Enablement';

    case Equifax = 'Equifax';

    case PartnerPortalReferrals = 'Partner Portal - Referrals';

    case Quotes = 'Quotes';

    case ReferralHubs = 'Referral Hubs';

    case ReferralHubAgreements = 'Referral Hubs - Agreements';

    case ReferralHubsOwned = 'Referral Hubs - Owned';

    case Tools = 'Tools';
}
