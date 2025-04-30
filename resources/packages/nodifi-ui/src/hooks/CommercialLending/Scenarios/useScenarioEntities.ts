import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useScenarioEntities = (application?: string, scenario?: string) => {
  return useQuery<{ id: string }[]>({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario, 'entities'],
    queryFn: () => clientApi.get(`applications/${application}/forms/commercial-scenarios/${scenario}/entities`),
    enabled: !!application && !!scenario,
  });
};
