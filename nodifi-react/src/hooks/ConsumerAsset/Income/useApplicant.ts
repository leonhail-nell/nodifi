import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useApplicant = (application?: string, person?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.Incomes.Data.Responses.ApplicantData>({
    queryKey: ['useApplicant', application, person],
    queryFn: () => client.get(`applications/${application}/forms/incomes/applicants/${person}`),
    enabled: !!application && !!person,
    ...options,
  });
};
