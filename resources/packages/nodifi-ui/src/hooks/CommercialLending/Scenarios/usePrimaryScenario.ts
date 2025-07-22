import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { transformBusinessDataResponse } from '../../../utils';

export const usePrimaryScenario = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', 'primary'],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData> =>
      clientApi.get(`applications/${application}/forms/commercial-scenarios/primary`),
    enabled: !!application,
    select: (data) => ({
      ...data,
      debtServicingBusinesses: data.debtServicingBusinesses.map((business) => transformBusinessDataResponse(business)),
    }),
    ...options,
  });
};
