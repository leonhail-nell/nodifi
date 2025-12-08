import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useScenario = (application?: string, scenario?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData> =>
      clientApi.get(`applications/${application}/forms/commercial-scenarios/${scenario}`),
    enabled: !!application && !!scenario,
    ...options,
  });
};
