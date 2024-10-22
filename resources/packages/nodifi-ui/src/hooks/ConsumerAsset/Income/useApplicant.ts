import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplicant = (application?: string, person?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Incomes.Data.Responses.IncomeOverviewData>({
    queryKey: ['applications', application, 'forms', 'incomes', 'people', person],
    queryFn: () => client.get(`applications/${application}/forms/incomes/people/${person}`),
    enabled: !!application && !!person,
    ...options,
  });
};
