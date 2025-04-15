import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetLoanSpecificDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.LoanDetailsData>({
    queryKey: ['applications', application, 'enablement', 'loan-details'],
    queryFn: () => client.get(`applications/${application}/enablement/loan-details`),
    enabled: !!application,
    refetchOnWindowFocus: true,
    ...options,
  });
};
