import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useApplicant = (application?: string, person?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.ApplicationForms.Incomes.Data.Responses.IncomeOverviewData>({
    queryKey: ['applications', application, 'forms', 'incomes', 'people', person],
    queryFn: () => clientApi.get(`applications/${application}/forms/incomes/people/${person}`),
    enabled: !!application && !!person,
    ...options,
  });
};
