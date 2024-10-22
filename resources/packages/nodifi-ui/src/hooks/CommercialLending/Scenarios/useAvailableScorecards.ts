import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAvailableScorecards = (application?: string, scenario?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario, 'available-scorecards'],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData[]> =>
      client.get(`applications/${application}/forms/commercial-scenarios/${scenario}/available-scorecards`),
    enabled: !!application && !!scenario,
  });
};
