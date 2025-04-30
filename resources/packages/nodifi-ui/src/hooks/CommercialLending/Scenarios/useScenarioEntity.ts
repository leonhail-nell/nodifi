import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useScenarioEntity = (
  application?: string,
  scenario?: string,
  entity?: string,
  options?: { useErrorBoundary: boolean }
) => {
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
      clientApi.get(
        `applications/${application}/forms/commercial-scenarios/${scenario}/commercial-scenario-entities/${entity}`
      ),
    enabled: !!application && !!scenario && !!entity,
    ...options,
  });
};
