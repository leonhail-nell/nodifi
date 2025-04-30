import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAvailableBusinesses = (
  application?: string,
  scenario?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario, 'available-businesses'],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData[]> =>
      clientApi.get(`applications/${application}/forms/commercial-scenarios/${scenario}/available-businesses`),
    enabled: !!application && !!scenario,
    ...options,
  });
};
