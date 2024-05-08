export const MAX_MONETARY_VALUE = 10000000000;

export interface CalculatedSubtotalRowProps {
  label: string;
  additionalLabel?: string;
  value?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.IndividualSubtotal;
  showPadding?: boolean;
}

export interface AcquisitionRowsProps {
  developmentCostsTotal?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.DevelopmentCostsTotal;
}

export interface DevelopmentRowsProps {
  developmentCostsTotal?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.DevelopmentCostsTotal;
}

export interface DevelopmentCostsTableProps {
  developmentCostsTotal?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.DevelopmentCostsTotal;
}

export interface PropertiesTableProps {
  propertyTotal?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.PropertyTotal;
}

export interface ProfitCalculationSummaryProps {
  grossRealisableValue?: App.Data.MoneyData;
  profitCalculations?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.ProfitCalculations;
}
