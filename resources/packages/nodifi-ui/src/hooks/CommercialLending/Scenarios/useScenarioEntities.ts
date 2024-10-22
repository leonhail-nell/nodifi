import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useScenarioEntities = (application?: string, scenario?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<{ id: string }[]>({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario, 'entities'],
    queryFn: () => client.get(`applications/${application}/forms/commercial-scenarios/${scenario}/entities`),
    enabled: !!application && !!scenario,
  });
};
