import { IndividualCostSchemaType } from '@/components';

export const MAX_MONETARY_VALUE = 10000000000;

export interface CalculatedSubtotalRowProps {
  label: string;
  additionalLabel?: string;
  value: IndividualCostSchemaType;
  showPadding?: boolean;
}

export interface ProfitCalculationsProps {
  profitCalculations?: App.Calculators.PropertyDevelopmentFundingWorksheet.Data.Responses.ProfitCalculations;
}
