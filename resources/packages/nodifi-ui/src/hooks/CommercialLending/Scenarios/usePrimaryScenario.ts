import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePrimaryScenario = (
  application?: string,
  options?: {
    useErrorBoundary?: boolean;
    enabled?: boolean;
  }
) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', 'primary'],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData> =>
      clientApi.get(`applications/${application}/forms/commercial-scenarios/primary`),
    ...options,
    enabled: !!application && !(options?.enabled === false),
  });
};
