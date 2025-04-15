import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditScenarioSchemaType } from '../../../schemas';

interface DebtServicingRatiosParams {
  application?: string;
  scenario?: string;
  data: Pick<EditScenarioSchemaType, 'debtServicingMethod' | 'debtServicingBusinesses'>;
}

export const useDebtServicingRatios = (data?: DebtServicingRatiosParams) => {
  const { client } = useHttpClientContext();

  return useQuery<App.ApplicationForms.CommercialScenarios.Data.Responses.DebtServicingRatios.DebtServicingRatioOutput>(
    {
      queryKey: [
        'applications',
        data?.application,
        'forms',
        'commercial-scenarios',
        data?.scenario,
        'calculate-debt-servicing',
        data?.data,
      ],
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
