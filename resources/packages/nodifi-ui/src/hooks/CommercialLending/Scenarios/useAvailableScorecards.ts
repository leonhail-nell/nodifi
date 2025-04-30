import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAvailableScorecards = (application?: string, scenario?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario, 'available-scorecards'],
    queryFn: (): Promise<App.ApplicationForms.Data.Responses.BusinessData[]> =>
      clientApi.get(`applications/${application}/forms/commercial-scenarios/${scenario}/available-scorecards`),
    enabled: !!application && !!scenario,
  });
};
