export type FinancialAnalysisTableData = {
  headers: {
    title: string;
    isAnnualised: boolean;
  }[];
  rows: {
    label: string;
    values: {
      year: string;
      value: string;
    }[];
  }[];
};
