import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAvailableBusinesses = (application?: string, scenario?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario, 'available-businesses'],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData[]> =>
      client.get(`applications/${application}/forms/commercial-scenarios/${scenario}/available-businesses`),
    enabled: !!application && !!scenario,
  });
};
