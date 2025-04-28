import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useGetPayoutDetails = (
  application?: string,
  enabled: boolean = true,
  options?: { useErrorBoundary: boolean }
) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Enablement.Data.Responses.PayoutData>({
    queryKey: ['applications', application, 'enablement', 'payout-details'],
    queryFn: () => client.get(`applications/${application}/enablement/payout-details`),
    enabled: !!application && enabled,
    ...options,
  });
};
