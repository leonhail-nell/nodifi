import { TypeOfNodifiEnumValuesAppLoanType } from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useApplication = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<
    App.Data.Applications.ApplicationData & {
      loan: App.Data.Applications.LoanData | null;
      type: TypeOfNodifiEnumValuesAppLoanType;
    }
  >({
    queryKey: ['applications', application, 'details'],
    queryFn: () => client.get(`applications/${application}`),
    enabled: !!application,
    ...options,
  });
};
