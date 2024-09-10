import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetLoanSpecificDetails = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.LoanData>({
    queryKey: ['useGetLoanSpecificDetails', application],
    queryFn: () => client.get(`applications/${application}/enablement/loan-details`),
  });
};
