export const MAX_MONETARY_VALUE = 10000000000;

export interface CalculatedSubtotalRowProps {
  label: string;
  additionalLabel?: string;
  value?: App.Calculators.PropertyDevelopmentFundingWorksheet.Data.IndividualSubtotal;
  showPadding?: boolean;
}

export interface AcquisitionRowsProps {
  developmentCostsTotal?: App.Calculators.PropertyDevelopmentFundingWorksheet.Data.DevelopmentCostsTotal;
}

export interface DevelopmentRowsProps {
  developmentCostsTotal?: App.Calculators.PropertyDevelopmentFundingWorksheet.Data.DevelopmentCostsTotal;
}

export interface DevelopmentCostsTableProps {
  developmentCostsTotal?: App.Calculators.PropertyDevelopmentFundingWorksheet.Data.DevelopmentCostsTotal;
}

export interface PropertiesTableProps {
  propertyTotal?: App.Calculators.PropertyDevelopmentFundingWorksheet.Data.PropertyTotal;
}

export interface ProfitCalculationSummaryProps {
  grossRealisableValue?: App.Data.MoneyData;
  profitCalculations?: App.Calculators.PropertyDevelopmentFundingWorksheet.Data.ProfitCalculations;
}
