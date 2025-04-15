import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useAvailableBusinesses = (
  application?: string,
  scenario?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario, 'available-businesses'],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData[]> =>
      client.get(`applications/${application}/forms/commercial-scenarios/${scenario}/available-businesses`),
    enabled: !!application && !!scenario,
    ...options,
  });
};
