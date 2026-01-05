import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetBankStatementInsights = (application?: string, enabled?: boolean) => {
  return useQuery<App.BankStatements.Data.Responses.InsightsData[]>({
    queryKey: ['applications', application, 'enablement', 'bank-statements', 'insights'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/bank-statements/insights`),
    enabled: !!application && enabled,
    placeholderData: keepPreviousData,
  });
};
