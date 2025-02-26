import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useGetPayoutDetails = (application?: string, options?: { useErrorBoundary: boolean }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.PayoutData>({
    queryKey: ['applications', application, 'enablement', 'payout-details'],
    queryFn: () => client.get(`applications/${application}/enablement/payout-details`),
    enabled: !!application,
    ...options,
  });
};
