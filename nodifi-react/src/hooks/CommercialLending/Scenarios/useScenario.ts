import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useScenario = (application?: string, scenario?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['useScenario', application, scenario],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData> =>
      client.get(`applications/${application}/forms/commercial-scenarios/${scenario}`),
    enabled: !!application && !!scenario,
  });
};
