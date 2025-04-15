import { usePaginated } from '../../usePaginated';

export const usePaginatedScenarios = (
  page: number,
  rows: number,
  application?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return usePaginated<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioRowData>(
    `applications/${application}/forms/commercial-scenarios`,
    ['applications', application, 'forms', 'commercial-scenarios', page, rows],
    page,
    rows,
    options
  );
};
