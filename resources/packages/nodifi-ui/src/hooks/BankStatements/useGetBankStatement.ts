import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetBankStatement = (application?: string, enabled?: boolean) => {
  return useQuery<App.BankStatements.Data.RecipientData[]>({
    queryKey: ['applications', application, 'enablement', 'bank-statements'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/bank-statements`),
    enabled: !!application && enabled,
    placeholderData: keepPreviousData,
  });
};
