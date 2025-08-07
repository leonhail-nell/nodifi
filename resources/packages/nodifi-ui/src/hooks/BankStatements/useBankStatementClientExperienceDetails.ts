import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useBankStatementClientExperienceDetails = (hashId?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.BankStatements.Data.Responses.ClientExperienceData>({
    queryKey: ['bank-statements', hashId, 'details'],
    queryFn: () => clientApi.get(`bank-statements/${hashId}/details`),
    enabled: !!hashId,
    ...options,
  });
};
