import { usePaginated } from '../../usePaginated';

export const usePaginatedPeopleCalculator = (
  page: number = 1,
  rows: number = 15,
  application?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return usePaginated<App.ApplicationForms.Feasibility.Data.PersonCalculatorData>(
    `applications/${application}/forms/feasibility/people`,
    ['applications', application, 'forms', 'feasibility', 'people', page, rows],
    page,
    rows,
    options
  );
};
