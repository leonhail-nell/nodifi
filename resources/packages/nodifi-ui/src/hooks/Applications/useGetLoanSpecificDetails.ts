import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetLoanSpecificDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.LoanDetailsData>({
    queryKey: ['useGetLoanSpecificDetails', application],
    queryFn: () => client.get(`applications/${application}/enablement/loan-details`),
    enabled: !!application,
    refetchOnWindowFocus: true,
    ...options,
  });
};
