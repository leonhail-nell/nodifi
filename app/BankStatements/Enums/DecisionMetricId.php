<?php

declare(strict_types=1);

namespace App\BankStatements\Enums;

enum DecisionMetricId: string
{
    case AutomotiveMonthly = 'AD010';

    case ChildrensRetailMonthly = 'AD011';

    case EducationMonthly = 'AD012';

    case GovernmentAndCouncilServicesMonthly = 'AD013';

    case GroceriesMonthly = 'AD014';

    case GymsAndOtherMembershipsMonthly = 'AD015';

    case HealthMonthly = 'AD016';

    case InsuranceDebitsOnlyMonthly = 'DM061';

    case PersonalCareMonthly = 'AD018';

    case PetCareMonthly = 'AD019';

    case TelecommunicationsMonthly = 'AD021';

    case TransportMonthly = 'AD022';

    case UtilitiesMonthly = 'AD023';

    case DiningOutMonthly = 'AD027';

    case DepartmentStoresMonthly = 'AD028';

    case EntertainmentMonthly = 'AD029';

    case GamblingMonthlyDebitOnly = 'DM143';

    case DonationsMonthly = 'AD031';

    case FinancialServicesMonthly = 'AD032';

    case TravelMonthly = 'AD033';

    case HomeImprovementMonthly = 'AD034';

    case OnlineRetailAndSubscriptionServicesMonthly = 'AD035';

    case RetailMonthly = 'AD036';

    case SubscriptionTVMonthly = 'AD038';

    case WagesMonthly = 'DM001';

    case CentrelinkMonthly = 'DM002';

    case RentDebitsExcludingStrata = 'DM131';

    case RentCreditsSimpleAverage = 'TZ064';

    case DishonoursMonthly = 'DM020';

    case OverdrawnMonthly = 'DM027';

    case DaysInNegative = 'AP001';

    case MonthlyDiscretionarySpendingTotal = 'AV003';

    case MonthlyExpensesSummaryLiving = 'AV007';

    case TotalLivingExpensesMonthly = 'BC001';

    case SACCLoansCountBy30DayPeriods = 'BF016';

    case NumberOfNonSACCLoans = 'BN017';

    case NumberOfBNPLProviders = 'BN020';

    case CentrelinkIrregularPaymentsMonthly = 'CC002';

    case GamblingPercentageOfIncome = 'CF005';

    case CountOfATMWithdrawals = 'CF006';

    case CentrelinkAsAPercentageOfTotalIncome = 'DM003';

    case NumberOfDishonours = 'DM004';

    case GamblingExpenditureMonthly = 'DM007';

    case CreditCardRepaymentsMonthly = 'DM015';

    case DebtCollectionConsolidationAndManagementMonthly = 'DM050';
}
