import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAvailableBorrowers = (
  application?: string,
  scenario?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario, 'available-borrowers'],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BorrowerData[]> =>
      clientApi.get(`applications/${application}/forms/commercial-scenarios/${scenario}/available-borrowers`),
    enabled: !!application && !!scenario,
    ...options,
  });
};
