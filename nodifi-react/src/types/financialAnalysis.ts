export type FinancialAnalysisTableData = {
  headers: string[];
  rows: {
    label: string;
    values: {
      year: string;
      value: string;
    }[];
  }[];
};
