import { clientApi } from '@nodifi/client-api';
import { transformBusinessDataResponse } from '@nodifi/utils';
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
    select: (data) => ({
      ...data,
      debtServicingBusinesses: data.debtServicingBusinesses.map((business) => transformBusinessDataResponse(business)),
    }),
    ...options,
    enabled: !!application && !(options?.enabled === false),
  });
};
