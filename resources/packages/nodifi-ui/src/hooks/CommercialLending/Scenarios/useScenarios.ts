import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useScenarios = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios'],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData[]> =>
      client.get(`applications/${application}/forms/commercial-scenarios`),
    enabled: !!application,
  });
};
