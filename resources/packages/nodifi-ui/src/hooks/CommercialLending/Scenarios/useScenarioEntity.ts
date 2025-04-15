import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

export const useScenarioEntity = (
  application?: string,
  scenario?: string,
  entity?: string,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: [
      'applications',
      application,
      'forms',
      'commercial-scenarios',
      scenario,
      'commercial-scenario-entities',
      entity,
    ],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioEntityData> =>
      client.get(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`
      ),
    enabled: !!application && !!scenario && !!entity,
    ...options,
  });
};
