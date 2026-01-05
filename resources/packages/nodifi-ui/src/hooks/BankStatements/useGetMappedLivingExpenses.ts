import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetMappedLivingExpenses = (
  application?: string,
  bankStatementRequests?: string[],
  enabled?: boolean
) => {
  return useQuery<App.BankStatements.Data.Responses.MappedLivingExpensesData>({
    queryKey: ['applications', application, 'enablement', 'bank-statements', 'living', 'mapped', bankStatementRequests],
    queryFn: () =>
      clientApi.get(`applications/${application}/enablement/bank-statements/living/mapped`, { bankStatementRequests }),
    enabled: !!application && enabled,
    placeholderData: keepPreviousData,
  });
};
