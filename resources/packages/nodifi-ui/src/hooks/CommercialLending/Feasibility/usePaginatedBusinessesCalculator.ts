import { usePaginated } from '../../usePaginated';

export const usePaginatedBusinessesCalculator = (
  page: number = 1,
  rows: number = 15,
  application?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return usePaginated<App.ApplicationForms.Feasibility.Data.BusinessCalculatorData>(
    `applications/${application}/forms/feasibility/businesses`,
    ['applications', application, 'forms', 'feasibility', 'businesses', page, rows],
    page,
    rows,
    options
  );
};
