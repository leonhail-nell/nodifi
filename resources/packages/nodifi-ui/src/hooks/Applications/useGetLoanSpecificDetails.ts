import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetLoanSpecificDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery<App.Enablement.Data.Responses.LoanDetailsData>({
    queryKey: ['applications', application, 'enablement', 'loan-details'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/loan-details`),
    enabled: !!application,
    refetchOnWindowFocus: true,
    ...options,
  });
};
