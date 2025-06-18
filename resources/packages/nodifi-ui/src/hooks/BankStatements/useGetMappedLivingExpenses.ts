import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetMappedLivingExpenses = (application?: string, enabled?: boolean) => {
  return useQuery<App.BankStatements.Data.Responses.MappedLivingExpenseData[]>({
    queryKey: ['applications', application, 'enablement', 'bank-statements', 'living', 'mapped'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/bank-statements/living/mapped`),
    enabled: !!application && enabled,
    keepPreviousData: true,
  });
};
