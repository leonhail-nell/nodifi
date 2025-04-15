import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { transformBusinessDataResponse } from '../../../utils';

export const useScenario = (application?: string, scenario?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'commercial-scenarios', scenario],
    queryFn: (): Promise<App.ApplicationForms.CommercialScenarios.Data.Responses.CommercialScenarioData> =>
      client.get(`applications/${application}/forms/commercial-scenarios/${scenario}`),
    enabled: !!application && !!scenario,
    select: (data) => ({
      ...data,
      debtServicingBusinesses: data.debtServicingBusinesses.map((business) => transformBusinessDataResponse(business)),
    }),
    ...options,
  });
};
