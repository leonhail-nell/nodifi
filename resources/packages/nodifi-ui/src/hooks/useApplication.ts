import { clientApi } from '@nodifi/client-api';
import { TypeOfNodifiEnumValuesAppLoanType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';

export const useApplication = (application?: string, options?: { throwOnError?: boolean; enabled?: boolean }) => {
  return useQuery<
    App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData | null;
      type: TypeOfNodifiEnumValuesAppLoanType;
    }
  >({
    queryKey: ['applications', application, 'details'],
    queryFn: () => clientApi.get(`applications/${application}`),
    enabled: !!application && options?.enabled,
    ...options,
  });
};
