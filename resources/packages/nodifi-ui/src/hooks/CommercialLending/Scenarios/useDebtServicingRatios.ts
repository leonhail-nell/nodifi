import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { EditScenarioSchemaType } from '../../../schemas';

interface DebtServicingRatiosParams {
  application?: string;
  scenario?: string;
  data: Pick<EditScenarioSchemaType, 'debtServicingMethod' | 'debtServicingScorecards'>;
}

export const useDebtServicingRatios = (data?: DebtServicingRatiosParams) => {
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
        return clientApi.post(
          `applications/${data?.application}/forms/commercial-scenarios/${data?.scenario}/calculate-debt-servicing`,
          data?.data
        );
      },
      placeholderData: keepPreviousData,
      enabled: !!data?.application && !!data?.scenario,
    }
  );
};
