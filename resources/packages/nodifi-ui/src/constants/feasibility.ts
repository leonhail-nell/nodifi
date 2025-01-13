import { CalculatorsEnumsCalculatorType, TypeOfCalculatorsEnumsCalculatorType } from '@/types/enums';

export const CalculatorTypeSlug: {
  [key in TypeOfCalculatorsEnumsCalculatorType]: string;
} = {
  [CalculatorsEnumsCalculatorType.StatementOfPosition]: 'statement-of-position',
  [CalculatorsEnumsCalculatorType.BusinessActivityStatement]: 'business-activity-statement',
  [CalculatorsEnumsCalculatorType.BusinessPlan]: 'business-plan',
  [CalculatorsEnumsCalculatorType.FinancialScorecard]: 'financial-scorecard',
  [CalculatorsEnumsCalculatorType.PropertyDevelopmentFundingWorksheet]: 'property-development-funding-worksheet',
  [CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry]: 'weighted-average-lease-expiry',
  [CalculatorsEnumsCalculatorType.TenancySchedule]: 'tenancy-schedule',
  [CalculatorsEnumsCalculatorType.AmortisationCalculator]: '',
};
