import { EditScenarioSchemaType } from '@/pages/CommercialLending/Scenarios/EditScenario.schema';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

interface DebtServicingRatiosParams {
  application?: string;
  scenario?: string;
  data: Pick<EditScenarioSchemaType, 'debtServicingMethod' | 'debtServicingBusinesses'>;
}

export const useDebtServicingRatios = (data?: DebtServicingRatiosParams) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.DebtServicingRatioOutput>(
    {
      queryKey: ['getDebtServicingRatios', data?.data],
      queryFn: () => {
        return client.post(
          `applications/${data?.application}/forms/commercial-scenarios/${data?.scenario}/calculate-debt-servicing`,
          data?.data
        );
      },
      keepPreviousData: true,
      enabled: !!data?.application && !!data?.scenario,
    }
  );
};
