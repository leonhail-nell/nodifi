import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useScenarioEntities = (application?: string, scenario?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<{ id: string }[]>({
    queryKey: ['useScenarioEntities', application, scenario],
    queryFn: () => client.get(`applications/${application}/forms/commercial-scenarios/${scenario}/entities`),
    enabled: !!application && !!scenario,
  });
};
